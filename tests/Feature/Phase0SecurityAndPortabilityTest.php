<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\HrAdmin;
use App\Models\Leave;
use App\Models\LeaveType;
use App\Models\Tl;
use App\Models\User;
use App\Services\LeaveRulesService;
use App\Support\CsvExporter;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Phase0SecurityAndPortabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_admin_signup_is_blocked_once_super_admin_exists(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('admin.signup'))
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('error');

        $this->post(route('admin.reg.submit'), [
            'name'                  => 'Attacker',
            'position'              => 'Hacker',
            'company_name'          => 'Evil Corp',
            'email'                 => 'attacker@example.com',
            'password'              => 'Password@123',
            'password_confirmation' => 'Password@123',
            'terms'                 => 'on',
        ])->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'attacker@example.com']);
    }

    public function test_weekend_calculation_defaults_to_bangladesh_friday_saturday(): void
    {
        $rules = app(LeaveRulesService::class);

        // Thu -> Sun spans Thu, Fri(weekend), Sat(weekend), Sun = 2 working days
        $this->assertSame(2, $rules->calculateWorkingDays('2027-01-07', '2027-01-10'));
        // Fri -> Sat = 0 working days
        $this->assertSame(0, $rules->calculateWorkingDays('2027-01-08', '2027-01-09'));
    }

    public function test_leave_rules_block_overdraft_and_overlapping_dates(): void
    {
        $this->seed(DatabaseSeeder::class);

        $employee    = Employee::where('email', 'employee@example.com')->firstOrFail();
        $casualLeave = LeaveType::where('name', 'Casual Leave')->firstOrFail();

        // Farhana already has 2 approved Casual days (8 remaining out of 10).
        // Requesting 12 working days in 2026 must fail overdraft validation.
        $start = Carbon::create(2026, 12, 14);
        $end   = Carbon::create(2026, 12, 31);

        $this->actingAs($employee, 'employee')
            ->post('/employee/leave_request', [
                'leave_type_id' => $casualLeave->id,
                'from_date'     => $start->format('Y-m-d'),
                'to_date'       => $end->format('Y-m-d'),
                'reason'        => 'Testing leave balance overdraft validation rule properly.',
            ])
            ->assertSessionHasErrors('leave_type_id');

        // Overlapping dates with existing approved Nov 29 - Nov 30, 2026 leave must be blocked
        $this->actingAs($employee, 'employee')
            ->post('/employee/leave_request', [
                'leave_type_id' => $casualLeave->id,
                'from_date'     => '2026-11-29',
                'to_date'       => '2026-11-30',
                'reason'        => 'Testing overlapping leave date validation rule properly.',
            ])
            ->assertSessionHasErrors('from_date');
    }

    public function test_team_lead_cannot_act_on_another_departments_leave_idor(): void
    {
        $this->seed(DatabaseSeeder::class);

        $tl   = Tl::where('email', 'teamlead@example.com')->firstOrFail();
        $arif = Employee::where('email', 'arif@example.com')->firstOrFail();

        // Ensure Arif is NOT in Rafiqul's managed departments
        $managedDeptIds = Department::where('hod_id', $tl->employee_id)->pluck('id')->all();
        $this->assertNotContains($arif->department_id, $managedDeptIds);

        $arifLeave = Leave::where('employee_id', $arif->id)->firstOrFail();

        $this->actingAs($tl, 'tl')->get("/team_lead/leave/{$arifLeave->id}")->assertForbidden();
        $this->actingAs($tl, 'tl')->patch("/team_lead/leave/{$arifLeave->id}/recommend", ['tl_note' => 'IDOR attempt'])->assertForbidden();
        $this->actingAs($tl, 'tl')->patch("/team_lead/leave/{$arifLeave->id}/not-recommend", ['tl_note' => 'IDOR attempt'])->assertForbidden();
    }

    public function test_finalized_leaves_cannot_be_overwritten_or_deleted(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin    = User::where('email', 'admin@example.com')->firstOrFail();
        $hr       = HrAdmin::where('email', 'hr@example.com')->firstOrFail();
        $employee = Employee::where('email', 'employee@example.com')->firstOrFail();

        $approvedLeave = Leave::where('employee_id', $employee->id)->where('status', 'approved')->firstOrFail();

        $this->actingAs($admin, 'web')->patch("/admin/leave/{$approvedLeave->id}/reject", ['hr_note' => 'Too late'])->assertForbidden();
        $this->actingAs($hr, 'Hr')->patch("/hr_admin/leave/{$approvedLeave->id}/reject", ['hr_note' => 'Too late'])->assertForbidden();
        $this->actingAs($hr, 'Hr')->delete("/hr_admin/leave/{$approvedLeave->id}")->assertForbidden();
    }

    public function test_private_leave_attachments_require_authorization(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $employee    = Employee::where('email', 'employee@example.com')->firstOrFail();
        $otherEmp    = Employee::where('email', 'mehedi@example.com')->firstOrFail();
        $admin       = User::where('email', 'admin@example.com')->firstOrFail();
        $annualLeave = LeaveType::where('name', 'Annual Leave')->firstOrFail();

        $file = UploadedFile::fake()->create('medical-note.pdf', 50, 'application/pdf');
        $monday = Carbon::today()->addWeeks(6)->startOfWeek(Carbon::MONDAY);

        $this->actingAs($employee, 'employee')->post('/employee/leave_request', [
            'leave_type_id' => $annualLeave->id,
            'from_date'     => $monday->format('Y-m-d'),
            'to_date'       => $monday->format('Y-m-d'),
            'reason'        => 'Submitting private medical document attachment for authorized review.',
            'attachment'    => $file,
        ])->assertRedirect('/employee/dashboard');

        $leave = Leave::where('employee_id', $employee->id)->where('status', 'pending')->latest('id')->firstOrFail();
        Storage::disk('local')->assertExists($leave->attachment);

        // Guest blocked (logout employee first)
        auth('employee')->logout();
        $this->get(route('leave.attachment.show', $leave))->assertUnauthorized();

        // Other employee blocked (reset guard first)
        auth('employee')->logout();
        $this->actingAs($otherEmp, 'employee')->get(route('leave.attachment.show', $leave))->assertForbidden();

        // Owner & Super Admin allowed
        auth('employee')->logout();
        $this->actingAs($employee, 'employee')->get(route('leave.attachment.show', $leave))->assertOk();
        auth('employee')->logout();
        $this->actingAs($admin, 'web')->get(route('leave.attachment.show', $leave))->assertOk();
    }

    public function test_csv_exporter_neutralizes_formula_injection(): void
    {
        $this->assertSame("'=CMD|' /C calc'!A0", CsvExporter::sanitizeCell("=CMD|' /C calc'!A0"));
        $this->assertSame("'+1+1", CsvExporter::sanitizeCell('+1+1'));
        $this->assertSame("'-2+3", CsvExporter::sanitizeCell('-2+3'));
        $this->assertSame("'@SUM(A1:A2)", CsvExporter::sanitizeCell('@SUM(A1:A2)'));
        $this->assertSame('Safe text', CsvExporter::sanitizeCell('Safe text'));
    }

    public function test_departments_and_leave_types_with_linked_records_cannot_be_deleted(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin       = User::where('email', 'admin@example.com')->firstOrFail();
        $department  = Department::has('employees')->firstOrFail();
        $leaveType   = LeaveType::has('leaves')->firstOrFail();

        $this->actingAs($admin, 'web')
            ->delete(route('admin.department.destroy', $department->id))
            ->assertRedirect(route('admin.department.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('departments', ['id' => $department->id, 'deleted_at' => null]);

        $this->actingAs($admin, 'web')
            ->delete(route('admin.leave.destroy', $leaveType->id))
            ->assertRedirect(route('admin.leave.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('leave_types', ['id' => $leaveType->id, 'deleted_at' => null]);
    }
}
