<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\HrAdmin;
use App\Models\Leave;
use App\Models\LeaveNotification;
use App\Models\LeaveType;
use App\Models\Tl;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LeaveWorkflowAndExportTest extends TestCase
{
    use RefreshDatabase;

    private function nextMonday(int $weeksAhead = 2): Carbon
    {
        return Carbon::today()->addWeeks($weeksAhead)->startOfWeek(Carbon::MONDAY);
    }

    public function test_leave_reason_requires_at_least_five_words(): void
    {
        $this->seed(DatabaseSeeder::class);
        $employee    = Employee::where('email', 'employee@example.com')->firstOrFail();
        $annualLeave = LeaveType::where('name', 'Annual Leave')->firstOrFail();
        $monday      = $this->nextMonday(3);

        // Fewer than 5 words must be rejected
        $this->actingAs($employee, 'employee')
            ->post('/employee/leave_request', [
                'leave_type_id' => $annualLeave->id,
                'from_date'     => $monday->format('Y-m-d'),
                'to_date'       => $monday->copy()->addDay()->format('Y-m-d'),
                'reason'        => 'Need two days off',
            ])
            ->assertSessionHasErrors([
                'reason' => 'The reason must contain at least 5 words.',
            ]);

        // 5 or more words must succeed (previously inverted > 5 check rejected this!)
        $this->actingAs($employee, 'employee')
            ->post('/employee/leave_request', [
                'leave_type_id' => $annualLeave->id,
                'from_date'     => $monday->format('Y-m-d'),
                'to_date'       => $monday->copy()->addDay()->format('Y-m-d'),
                'reason'        => 'Requesting two days of annual leave for scheduled family travel.',
            ])
            ->assertRedirect('/employee/dashboard')
            ->assertSessionHasNoErrors();
    }

    public function test_complete_four_role_demo_walkthrough_updates_notifications_attachments_and_balances(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $employee    = Employee::where('email', 'employee@example.com')->firstOrFail();
        $tl          = Tl::where('email', 'teamlead@example.com')->firstOrFail();
        $hr          = HrAdmin::where('email', 'hr@example.com')->firstOrFail();
        $admin       = User::where('email', 'admin@example.com')->firstOrFail();
        $annualLeave = LeaveType::where('name', 'Annual Leave')->firstOrFail();

        // Step 1: Sign in as Employee, check initial balance (14 Annual, 32 Total remaining), submit 2-day leave with attachment
        $this->post(route('admin.login.submit'), [
            'email'    => $employee->email,
            'password' => DemoSeeder::DEMO_PASSWORD,
        ])->assertRedirect('/employee/dashboard');

        $empDash = $this->get('/employee/dashboard');
        $empDash->assertOk();
        $empDash->assertViewHas('annualBalance', 14);
        $empDash->assertViewHas('remainingLeaves', 32);

        $monday = $this->nextMonday(4);
        if ($monday->year !== now()->year) {
            // Keep leave inside the current calendar year when running in late December
            $monday = Carbon::today()->addDay();
            while (in_array($monday->dayOfWeekIso, [Carbon::FRIDAY, Carbon::SATURDAY], true)) {
                $monday->addDay();
            }
        }
        $tuesday = $monday->copy()->addDay();
        while (in_array($tuesday->dayOfWeekIso, [Carbon::FRIDAY, Carbon::SATURDAY], true)) {
            $tuesday->addDay();
        }
        $attachment = UploadedFile::fake()->create('supporting-doc.pdf', 150, 'application/pdf');

        $this->post('/employee/leave_request', [
            'leave_type_id' => $annualLeave->id,
            'from_date'     => $monday->format('Y-m-d'),
            'to_date'       => $tuesday->format('Y-m-d'),
            'reason'        => 'Attending out-of-town family event with full backend sprint handover completed.',
            'attachment'    => $attachment,
        ])->assertRedirect('/employee/dashboard');

        $leave = Leave::where('employee_id', $employee->id)
            ->where('status', 'pending')
            ->latest('id')
            ->firstOrFail();

        $this->assertSame(2, (int) $leave->duration);
        $this->assertNotNull($leave->attachment);
        Storage::disk('local')->assertExists($leave->attachment);
        Storage::disk('public')->assertMissing($leave->attachment);

        // Team Lead received unread notification
        $this->assertTrue(
            LeaveNotification::where('leave_id', $leave->id)
                ->where('recipient_type', 'tl')
                ->where('recipient_id', $tl->id)
                ->whereNull('read_at')
                ->exists()
        );

        $this->post('/employee/logout')->assertRedirect(route('admin.login'));

        // Step 2: Sign in as Team Lead, view leave + attachment, and Recommend
        $this->post(route('admin.login.submit'), [
            'email'    => $tl->email,
            'password' => DemoSeeder::DEMO_PASSWORD,
        ])->assertRedirect('/team_lead/dashboard');

        $this->get("/team_lead/leave/{$leave->id}")
            ->assertOk()
            ->assertSee($employee->name)
            ->assertSee('View');

        $this->patch("/team_lead/leave/{$leave->id}/recommend", [
            'tl_note' => 'Code reviews and handover completed; recommended for approval.',
        ])->assertRedirect();

        $this->assertSame('recommended', $leave->fresh()->tl_status);
        $this->assertTrue(
            LeaveNotification::where('leave_id', $leave->id)
                ->where('recipient_type', 'hr')
                ->where('recipient_id', $hr->id)
                ->exists()
        );

        $this->post('/team_lead/logout')->assertRedirect(route('admin.login'));

        // Step 3: Sign in as HR Admin, inspect leave, and Forward/Recommend to Super Admin
        $this->post(route('admin.login.submit'), [
            'email'    => $hr->email,
            'password' => DemoSeeder::DEMO_PASSWORD,
        ])->assertRedirect('/hr_admin/dashboard');

        $this->get("/hr_admin/leave/{$leave->id}")
            ->assertOk()
            ->assertSee('Code reviews and handover completed');

        $this->patch("/hr_admin/leave/{$leave->id}/recommend", [
            'hr_note' => 'Verified annual leave balance (14 days available); forwarding to Super Admin.',
        ])->assertRedirect();

        $this->assertSame('recommended', $leave->fresh()->hr_status);
        $this->assertSame('pending', $leave->fresh()->status);

        $this->post('/hr_admin/logout')->assertRedirect(route('admin.login'));

        // Step 4: Sign in as Super Admin, verify leave in Final Approval Queue, and Approve
        $this->post(route('admin.login.submit'), [
            'email'    => $admin->email,
            'password' => DemoSeeder::DEMO_PASSWORD,
        ])->assertRedirect('/admin/dashboard');

        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertSee($employee->name);

        $this->get("/admin/leave/{$leave->id}")
            ->assertOk()
            ->assertSee('Verified annual leave balance');

        $this->patch("/admin/leave/{$leave->id}/approve")
            ->assertRedirect();

        $this->assertSame('approved', $leave->fresh()->status);

        // Employee, Team Lead, and HR received final decision notifications
        $this->assertTrue(
            LeaveNotification::where('leave_id', $leave->id)
                ->where('recipient_type', 'employee')
                ->where('recipient_id', $employee->id)
                ->where('type', 'hr_approved')
                ->exists()
        );

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));

        // Step 5: Verify Employee's updated leave balance and history
        $this->post(route('admin.login.submit'), [
            'email'    => $employee->email,
            'password' => DemoSeeder::DEMO_PASSWORD,
        ])->assertRedirect('/employee/dashboard');

        $updatedDash = $this->get('/employee/dashboard');
        $updatedDash->assertOk();
        $updatedDash->assertViewHas('annualBalance', 12);
        $updatedDash->assertViewHas('annualUsed', 2);
        $updatedDash->assertViewHas('remainingLeaves', 30);

        $this->get('/employee/leave/history?filter=approved')
            ->assertOk()
            ->assertSee('Annual Leave');
    }

    public function test_team_lead_decline_and_super_admin_reject_do_not_deduct_balance(): void
    {
        $this->seed(DatabaseSeeder::class);

        $employee  = Employee::where('email', 'employee@example.com')->firstOrFail();
        $tl        = Tl::where('email', 'teamlead@example.com')->firstOrFail();
        $admin     = User::where('email', 'admin@example.com')->firstOrFail();
        $sickLeave = LeaveType::where('name', 'Sick Leave')->firstOrFail();
        $monday    = $this->nextMonday(5);

        $this->actingAs($employee, 'employee')->post('/employee/leave_request', [
            'leave_type_id' => $sickLeave->id,
            'from_date'     => $monday->format('Y-m-d'),
            'to_date'       => $monday->format('Y-m-d'),
            'reason'        => 'Requesting one day off for routine outpatient consultation appointment.',
        ])->assertRedirect('/employee/dashboard');

        $leave = Leave::where('employee_id', $employee->id)->where('status', 'pending')->firstOrFail();

        $this->actingAs($tl, 'tl')->patch("/team_lead/leave/{$leave->id}/not-recommend", [
            'tl_note' => 'Critical release freeze on that Monday; please reschedule.',
        ])->assertRedirect();

        $this->assertSame('rejected', $leave->fresh()->status);
        $this->assertSame('not_recommended', $leave->fresh()->tl_status);

        // Super Admin rejecting seeded escalated leave (Arif) requires hr_note and preserves balance
        $arif      = Employee::where('email', 'arif@example.com')->firstOrFail();
        $arifLeave = Leave::where('employee_id', $arif->id)->where('status', 'pending')->firstOrFail();

        $this->actingAs($admin, 'web')->patch("/admin/leave/{$arifLeave->id}/reject", [
            'hr_note' => 'Workshop dates overlap with client product launch.',
        ])->assertRedirect();

        $this->assertSame('rejected', $arifLeave->fresh()->status);
        $this->actingAs($employee, 'employee')
            ->get('/employee/dashboard')
            ->assertViewHas('sickBalance', 10);
    }

    public function test_csv_exports_stream_valid_data_for_admin_and_hr(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin    = User::where('email', 'admin@example.com')->firstOrFail();
        $hr       = HrAdmin::where('email', 'hr@example.com')->firstOrFail();
        $employee = Employee::where('email', 'employee@example.com')->firstOrFail();

        $adminExports = [
            '/admin/leave/export-csv'         => 'Farhana Rahman',
            '/admin/leave/history/export-csv' => 'Farhana Rahman',
            '/admin/employee/export-csv'      => 'EMP-1002',
            "/admin/employee/{$employee->id}/export-csv" => 'LEAVE HISTORY',
        ];

        foreach ($adminExports as $url => $expectedSnippet) {
            $res = $this->actingAs($admin, 'web')->get($url);
            $res->assertOk();
            $this->assertStringContainsString('text/csv', (string) $res->headers->get('Content-Type'));
            $this->assertStringContainsString($expectedSnippet, $res->streamedContent());
        }

        $empLeave = Leave::where('employee_id', $employee->id)->firstOrFail();

        $hrExports = [
            '/hr_admin/leave/export-csv'         => 'Farhana Rahman',
            '/hr_admin/leave/history/export-csv' => 'Farhana Rahman',
            '/hr_admin/employee/export-csv'      => 'EMP-1002',
            "/hr_admin/employee/{$employee->id}/export-csv" => optional($empLeave->from_date)->format('Y-m-d') ?? $empLeave->from_date,
        ];

        foreach ($hrExports as $url => $expectedSnippet) {
            $res = $this->actingAs($hr, 'Hr')->get($url);
            $res->assertOk();
            $this->assertStringContainsString('text/csv', (string) $res->headers->get('Content-Type'));
            $this->assertStringContainsString($expectedSnippet, $res->streamedContent());
        }
    }
}
