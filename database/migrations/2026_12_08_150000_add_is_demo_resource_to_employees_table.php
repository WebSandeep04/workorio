<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Skip migration on master db
        if (Schema::getConnection()->getName() === 'mysql') {
            return;
        }

        if (Schema::hasTable('employees') && !Schema::hasColumn('employees', 'is_demo_resource')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->boolean('is_demo_resource')->default(0)->after('is_attendance_anywhere');
            });
        }
    }

    public function down(): void
    {
        // Skip migration on master db
        if (Schema::getConnection()->getName() === 'mysql') {
            return;
        }

        if (Schema::hasTable('employees') && Schema::hasColumn('employees', 'is_demo_resource')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->dropColumn('is_demo_resource');
            });
        }
    }
};
