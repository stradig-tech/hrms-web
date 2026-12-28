<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Replace restrictive ENUMs with portable string(32) columns for SQLite <-> MySQL 8 strict compatibility
        if (Schema::hasTable('leaves')) {
            Schema::table('leaves', function (Blueprint $table) {
                $table->string('tl_status', 32)->default('pending')->change();
                $table->string('hr_status', 32)->nullable()->change();
                $table->string('status', 32)->default('pending')->change();
            });
        }

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 40)->default('super_admin')->change();
            });
        }

        if (Schema::hasTable('employees') && Schema::hasColumn('employees', 'status')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->string('status', 32)->default('pending')->change();
            });
        }

        // 2. Add SoftDeletes columns where missing (leaves already has deleted_at)
        foreach (['employees', 'departments', 'leave_types'] as $tableName) {
            if (Schema::hasTable($tableName) && ! Schema::hasColumn($tableName, 'deleted_at')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->softDeletes();
                });
            }
        }

        // 3. Link notifications to specific leave records to prevent cross-leave mass updates
        if (Schema::hasTable('notifications') && ! Schema::hasColumn('notifications', 'leave_id')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->foreignId('leave_id')
                    ->nullable()
                    ->constrained('leaves')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('notifications') && Schema::hasColumn('notifications', 'leave_id')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->dropConstrainedForeignId('leave_id');
            });
        }

        foreach (['employees', 'departments', 'leave_types'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'deleted_at')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropSoftDeletes();
                });
            }
        }
    }
};
