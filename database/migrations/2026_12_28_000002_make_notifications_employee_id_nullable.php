<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('notifications') && Schema::hasColumn('notifications', 'employee_id')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->unsignedBigInteger('employee_id')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        // Intentionally left non-destructive so existing department notifications stay valid.
    }
};
