<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Category 1: Tenant-Only Migration
        if (Schema::getConnection()->getName() === 'mysql') {
            return;
        }

        if (!Schema::hasTable('system_email_alerts')) {
            return;
        }

        DB::table('system_email_alerts')->updateOrInsert(
            ['mail_code' => 'DEMO_DAILY_SCHEDULE'],
            [
                'name' => "Today's Assigned Demos",
                'category' => 'Calendar',
                'default_time' => '09:30 AM',
                'description' => 'Daily morning schedule sent at 9:30 AM to each demo presenter listing all demos assigned to them today.',
                'is_active' => 1,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        if (Schema::getConnection()->getName() === 'mysql') {
            return;
        }

        if (Schema::hasTable('system_email_alerts')) {
            DB::table('system_email_alerts')->where('mail_code', 'DEMO_DAILY_SCHEDULE')->delete();
        }
    }
};
