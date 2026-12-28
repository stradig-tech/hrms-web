<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\HrAdmin;
use App\Models\Notification;
use App\Models\Tl;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeAndDepartmentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_manage_departments_and_leave_types(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin, 'web')
            ->post('/admin/department', [
                'name'        => 'Customer Success',
                'description' => 'Client onboarding and account management.',
            ])
            ->assertRedirect(route('admin.department.index'));

        $this->assertDatabaseHas('departments', ['name' => 'Customer Success']);

        $this->actingAs($admin, 'web')
            ->post('/admin/leave_store', [
                'name'         => 'Parental Leave',
                'days_allowed' => 15,
                'description'  => 'Paid parental bonding leave.',
                'is_active'    => 1,
            ])
            ->assertRedirect(route('admin.leave.index'));

        $this->assertDatabaseHas('leave_types', ['name' => 'Parental Leave', 'days_allowed' => 15]);
    }

    public function test_hr_onboarding_creates_pending_employee_and_super_admin_approval_activates_login(): void
    {
        $this->seed(DatabaseSeeder::class);
        $hr    = HrAdmin::where('email', 'hr@example.com')->firstOrFail();
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $dept  = Department::where('name', 'Engineering')->firstOrFail();

        $this->actingAs($hr, 'Hr')
            ->post('/hr_admin/employee', [
                'name'          => 'Nadia Sultana',
                'email'         => 'nadia@example.com',
                'phone'         => '01722000111',
                'employee_id'   => 'EMP-2001',
                'nid'           => '1998002002001',
                'blood_group'   => 'A+',
                'gender'        => 'female',
                'department_id' => $dept->id,
                'designation'   => 'Backend Engineer',
                'role'          => 'employee',
                'hire_date'     => today()->format('Y-m-d'),
                'password'      => DemoSeeder::DEMO_PASSWORD,
            ])
            ->assertRedirect(route('hr_admin.employee.index'));

        $nadia = Employee::where('email', 'nadia@example.com')->firstOrFail();
        $this->assertSame('pending', $nadia->status);
        $this->assertDatabaseHas('notifications', [
            'type'        => 'employee_creation',
            'employee_id' => $nadia->id,
            'status'      => 'pending',
        ]);

        // Super Admin approves onboarding
        $this->actingAs($admin, 'web')
            ->put("/admin/employee/{$nadia->id}/approve")
            ->assertRedirect();

        $this->assertSame('active', $nadia->fresh()->status);

        // Newly approved employee can now sign in
        $this->post(route('admin.login.submit'), [
            'email'    => 'nadia@example.com',
            'password' => DemoSeeder::DEMO_PASSWORD,
        ])->assertRedirect('/employee/dashboard');
    }

    public function test_hr_team_lead_request_can_be_approved_by_super_admin(): void
    {
        $this->seed(DatabaseSeeder::class);
        $hr         = HrAdmin::where('email', 'hr@example.com')->firstOrFail();
        $admin      = User::where('email', 'admin@example.com')->firstOrFail();
        $operations = Department::where('name', 'People & Operations')->firstOrFail();
        $sadia      = Employee::where('email', 'sadia@example.com')->firstOrFail();

        $this->actingAs($hr, 'Hr')
            ->post("/hr_admin/tl-assignment/{$sadia->id}/toggle", [
                'action'         => 'assign',
                'department_ids' => [$operations->id],
            ])
            ->assertRedirect();

        $notif = Notification::where('type', 'tl_assignment_request')
            ->where('employee_id', $sadia->id)
            ->where('status', 'pending')
            ->firstOrFail();

        $this->actingAs($admin, 'web')
            ->put("/admin/tl-assignment/{$notif->id}/approve")
            ->assertRedirect();

        $this->assertSame('team_lead', $sadia->fresh()->role);
        $this->assertSame($sadia->id, $operations->fresh()->hod_id);
        $this->assertTrue(Tl::where('employee_id', $sadia->id)->exists());
    }

    public function test_all_primary_screens_render_without_errors_across_roles(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        foreach ([
            '/admin/dashboard',
            '/admin/department',
            '/admin/employee',
            '/admin/teamlead',
            '/admin/employee-leave',
            '/admin/leave_index',
            '/admin/leave/history',
            '/admin/notifications',
            '/admin/employee-activity',
            '/admin/profile/edit',
        ] as $url) {
            $this->actingAs($admin, 'web')->get($url)->assertOk();
        }

        $hr = HrAdmin::where('email', 'hr@example.com')->firstOrFail();
        foreach ([
            '/hr_admin/dashboard',
            '/hr_admin/employee',
            '/hr_admin/employee-directory',
            '/hr_admin/employee/create',
            '/hr_admin/teamlead-assignment',
            '/hr_admin/employee-leave',
            '/hr_admin/leave',
            '/hr_admin/leave/history',
            '/hr_admin/leave/tl-review',
            '/hr_admin/notifications',
            '/hr_admin/employee-activity',
            '/hr_admin/profile/edit',
        ] as $url) {
            $this->actingAs($hr, 'Hr')->get($url)->assertOk();
        }

        $tl = Tl::where('email', 'teamlead@example.com')->firstOrFail();
        foreach ([
            '/team_lead/dashboard',
            '/team_lead/members',
            '/team_lead/recommend',
            '/team_lead/leave',
            '/team_lead/notifications',
            '/team_lead/profile',
            '/team_lead/profile/edit',
        ] as $url) {
            $this->actingAs($tl, 'tl')->get($url)->assertOk();
        }

        $employee = Employee::where('email', 'employee@example.com')->firstOrFail();
        foreach ([
            '/employee/dashboard',
            '/employee/leave',
            '/employee/leave/history',
            '/employee/notifications',
            '/employee/profile',
            '/employee/profile/edit',
        ] as $url) {
            $this->actingAs($employee, 'employee')->get($url)->assertOk();
        }
    }
}
