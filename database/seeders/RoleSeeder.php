<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'hr_admin', 'guard_name' => 'Hr']);
        Role::firstOrCreate(['name' => 'team_lead', 'guard_name' => 'tl']);
        Role::firstOrCreate(['name' => 'employee', 'guard_name' => 'employee']);
    }
}
