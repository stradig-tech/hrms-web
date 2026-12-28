<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE employees MODIFY status ENUM('pending', 'active', 'inactive') NOT NULL DEFAULT 'pending'");
        } else {
            Schema::table('employees', function (Blueprint $table) {
                $table->enum('status', ['pending', 'active', 'inactive'])->default('pending')->change();
            });
        }
    }

    public function down(): void
    {
        DB::statement("UPDATE employees SET status = 'inactive' WHERE status = 'pending'");

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE employees MODIFY status ENUM('active', 'inactive') NOT NULL DEFAULT 'active'");
        } else {
            Schema::table('employees', function (Blueprint $table) {
                $table->enum('status', ['active', 'inactive'])->default('active')->change();
            });
        }
    }
};