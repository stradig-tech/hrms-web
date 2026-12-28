<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\HrAdmin;
use App\Models\Notification;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HrOperationsWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_hr_can_manage_departments_and_notify_super_admin(): void
    {
        $this->seed(DatabaseSeeder::class);

        $hr = HrAdmin::where('email', 'hr@example.com')->firstOrFail();

        $this->actingAs($hr, 'Hr')
            ->get(route('hr_admin.department.index'))
            ->assertOk()
            ->assertSee('Engineering')
            ->assertSee('Add Department');

        // Create department via full form
        $this->actingAs($hr, 'Hr')
            ->post(route('hr_admin.department.store'), [
                'name'        => 'Digital Marketing',
                'description' => 'Growth, SEO, and paid media campaigns.',
                'status'      => 'active',
            ])
            ->assertRedirect(route('hr_admin.department.index'))
            ->assertSessionHas('success');

        $dept = Department::where('name', 'Digital Marketing')->firstOrFail();
        $this->assertSame('active', $dept->status);

        // Super Admin receives department_update notification
        $this->assertTrue(
            Notification::where('type', 'department_update')
                ->where('message', 'like', '%Digital Marketing%')
                ->exists()
        );

        // Update department name & status
        $this->actingAs($hr, 'Hr')
            ->put(route('hr_admin.department.update', $dept->id), [
                'name'        => 'Growth & Marketing',
                'description' => 'Updated growth team.',
                'status'      => 'inactive',
            ])
            ->assertRedirect(route('hr_admin.department.index'))
            ->assertSessionHas('success');

        $this->assertSame('Growth & Marketing', $dept->fresh()->name);
        $this->assertSame('inactive', $dept->fresh()->status);

        // Delete empty department succeeds
        $this->actingAs($hr, 'Hr')
            ->delete(route('hr_admin.department.destroy', $dept->id))
            ->assertRedirect(route('hr_admin.department.index'))
            ->assertSessionHas('success');

        // Cannot delete department with active employees
        $eng = Department::where('name', 'Engineering')->firstOrFail();
        $this->actingAs($hr, 'Hr')
            ->delete(route('hr_admin.department.destroy', $eng->id))
            ->assertRedirect(route('hr_admin.department.index'))
            ->assertSessionHas('error');
    }

    public function test_hr_can_quick_add_department_inline_and_submit_new_hire_for_admin_approval(): void
    {
        $this->seed(DatabaseSeeder::class);

        $hr    = HrAdmin::where('email', 'hr@example.com')->firstOrFail();
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        // HR opens New Hire page and sees inline New Department trigger & Pending Approval status notice
        $this->actingAs($hr, 'Hr')
            ->get(route('hr_admin.employee.create'))
            ->assertOk()
            ->assertSee('New Department')
            ->assertSee('Pending Super Admin Approval');

        // HR quick-adds a department via JSON endpoint
        $res = $this->actingAs($hr, 'Hr')
            ->postJson(route('hr_admin.department.quick-store'), [
                'name'        => 'Customer Success',
                'description' => 'Client onboarding and retention.',
            ]);

        $res->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('department.name', 'Customer Success');

        $deptId = $res->json('department.id');

        // Duplicate name rejected cleanly
        $this->actingAs($hr, 'Hr')
            ->postJson(route('hr_admin.department.quick-store'), [
                'name' => 'Customer Success',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('name');

        // HR submits new hire into the newly created department
        $this->actingAs($hr, 'Hr')
            ->post(route('hr_admin.employee.store'), [
                'name'          => 'Tariq Mahmud',
                'email'         => 'tariq.cs@example.com',
                'nid'           => '1994001009999',
                'blood_group'   => 'O+',
                'department_id' => $deptId,
                'designation'   => 'Customer Success Specialist',
                'role'          => 'employee',
                'hire_date'     => today()->format('Y-m-d'),
                'password'      => DemoSeeder::DEMO_PASSWORD,
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $emp = Employee::where('email', 'tariq.cs@example.com')->firstOrFail();
        $this->assertSame('pending', $emp->status);
        $this->assertSame($deptId, $emp->department_id);

        // Super Admin views Employee Request page and sees Approve/Reject buttons
        auth('Hr')->logout();
        $this->actingAs($admin, 'web')
            ->get(route('admin.employee.creation_view', $emp->id))
            ->assertOk()
            ->assertSee('Take Action')
            ->assertSee('Approve');

        // Super Admin approves -> employee becomes active and can log in
        $this->actingAs($admin, 'web')
            ->put(route('admin.employee.approve', $emp->id))
            ->assertRedirect();

        $this->assertSame('active', $emp->fresh()->status);

        auth('web')->logout();
        $this->post(route('admin.login.submit'), [
            'email'    => 'tariq.cs@example.com',
            'password' => DemoSeeder::DEMO_PASSWORD,
        ])->assertRedirect('/employee/dashboard');
    }

    public function test_hr_leave_management_and_tl_review_pages_render_and_are_role_protected(): void
    {
        $this->seed(DatabaseSeeder::class);

        $hr  = HrAdmin::where('email', 'hr@example.com')->firstOrFail();
        $emp = Employee::where('email', 'employee@example.com')->firstOrFail();

        $this->actingAs($hr, 'Hr')->get(route('hr_admin.employee_leave.index'))->assertOk();
        $this->actingAs($hr, 'Hr')->get(route('hrm.leave.tl_review'))->assertOk();
        $this->actingAs($hr, 'Hr')->get(route('hr_admin.leave.create'))->assertOk();
        $this->actingAs($hr, 'Hr')->get(route('hr_admin.leave.history'))->assertOk();

        // Employee cannot access HR department routes
        auth('Hr')->logout();
        $this->actingAs($emp, 'employee')->get(route('hr_admin.department.index'))->assertForbidden();
        $this->actingAs($emp, 'employee')->postJson(route('hr_admin.department.quick-store'), ['name' => 'Hack'])->assertForbidden();
    }
}
