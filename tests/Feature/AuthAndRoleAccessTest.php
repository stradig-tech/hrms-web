<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveType;
use App\Models\Tl;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_all_role_portals(): void
    {
        $protectedUrls = [
            '/admin/dashboard',
            '/admin/department',
            '/admin/leave_index',
            '/admin/leave/history',
            '/hr_admin/dashboard',
            '/hr_admin/employee',
            '/hr_admin/leave/history',
            '/team_lead/dashboard',
            '/team_lead/recommend',
            '/employee/dashboard',
            '/employee/leave/history',
            '/employee/notifications',
        ];

        foreach ($protectedUrls as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }
    }

    public function test_demo_seeder_is_repeatable_and_dashboard_counts_match_database(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(4, Department::count());
        $this->assertSame(3, LeaveType::count());
        $this->assertSame(8, Employee::count());
        $this->assertSame(2, Tl::count());

        $this->post(route('admin.login.submit'), [
            'email'    => 'admin@example.com',
            'password' => DemoSeeder::DEMO_PASSWORD,
        ])->assertRedirect('/admin/dashboard');

        $response = $this->get('/admin/dashboard');
        $response->assertOk();
        $response->assertViewHas('totalEmployees', 8);
        $response->assertViewHas('totalDepartments', 4);
        $response->assertViewHas('totalTeamLeads', 2);
    }

    public function test_each_demo_role_can_login_view_own_screens_and_logout_cleanly(): void
    {
        $this->seed(DatabaseSeeder::class);

        $cases = [
            [
                'email'     => 'admin@example.com',
                'guard'     => 'web',
                'dashboard' => '/admin/dashboard',
                'profile'   => '/admin/profile',
                'logout'    => '/admin/logout',
            ],
            [
                'email'     => 'hr@example.com',
                'guard'     => 'Hr',
                'dashboard' => '/hr_admin/dashboard',
                'profile'   => '/hr_admin/profile',
                'logout'    => '/hr_admin/logout',
            ],
            [
                'email'     => 'teamlead@example.com',
                'guard'     => 'tl',
                'dashboard' => '/team_lead/dashboard',
                'profile'   => '/team_lead/profile',
                'logout'    => '/team_lead/logout',
            ],
            [
                'email'     => 'employee@example.com',
                'guard'     => 'employee',
                'dashboard' => '/employee/dashboard',
                'profile'   => '/employee/profile',
                'logout'    => '/employee/logout',
            ],
        ];

        foreach ($cases as $case) {
            $this->post(route('admin.login.submit'), [
                'email'    => $case['email'],
                'password' => DemoSeeder::DEMO_PASSWORD,
            ])->assertRedirect($case['dashboard']);

            $this->assertAuthenticated($case['guard']);
            $this->get($case['dashboard'])->assertOk();
            $this->get($case['profile'])->assertOk();

            $this->post($case['logout'])->assertRedirect(route('admin.login'));
            $this->assertGuest($case['guard']);
        }
    }

    public function test_pending_employee_cannot_login_until_approved(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post(route('admin.login.submit'), [
            'email'    => 'kamrul@example.com',
            'password' => DemoSeeder::DEMO_PASSWORD,
        ])->assertSessionHas('error');

        $this->assertGuest('employee');
    }

    public function test_roles_cannot_access_each_others_portals(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Employee cannot reach Admin, HR, or Team Lead portals
        $this->post(route('admin.login.submit'), [
            'email'    => 'employee@example.com',
            'password' => DemoSeeder::DEMO_PASSWORD,
        ]);
        $this->get('/admin/dashboard')->assertForbidden();
        $this->get('/hr_admin/dashboard')->assertForbidden();
        $this->get('/team_lead/dashboard')->assertForbidden();
        $this->post('/employee/logout');

        // Team Lead cannot reach Admin, HR, or Employee portals
        $this->post(route('admin.login.submit'), [
            'email'    => 'teamlead@example.com',
            'password' => DemoSeeder::DEMO_PASSWORD,
        ]);
        $this->get('/admin/dashboard')->assertForbidden();
        $this->get('/hr_admin/dashboard')->assertForbidden();
        $this->get('/employee/dashboard')->assertForbidden();
        $this->post('/team_lead/logout');

        // HR Admin cannot reach Super Admin, Team Lead, or Employee portals
        $this->post(route('admin.login.submit'), [
            'email'    => 'hr@example.com',
            'password' => DemoSeeder::DEMO_PASSWORD,
        ]);
        $this->get('/admin/dashboard')->assertForbidden();
        $this->get('/admin/department')->assertForbidden();
        $this->get('/team_lead/dashboard')->assertForbidden();
        $this->get('/employee/dashboard')->assertForbidden();
        $this->post('/hr_admin/logout');

        // Super Admin cannot reach HR, Team Lead, or Employee portals
        $this->post(route('admin.login.submit'), [
            'email'    => 'admin@example.com',
            'password' => DemoSeeder::DEMO_PASSWORD,
        ]);
        $this->get('/hr_admin/dashboard')->assertForbidden();
        $this->get('/team_lead/dashboard')->assertForbidden();
        $this->get('/employee/dashboard')->assertForbidden();
    }
}
