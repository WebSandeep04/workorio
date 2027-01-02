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
            ['mail_code' => 'SALES_FUNNEL_REPORT'],
            [
                'name' => 'Daily Sales Funnel Report',
                'category' => 'Sales',
                'default_time' => '08:00 PM',
                'description' => 'Daily 8:00 PM visual sales funnel summary showing all company lead counts across pipeline stages and deal outcomes.',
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
            DB::table('system_email_alerts')->where('mail_code', 'SALES_FUNNEL_REPORT')->delete();
        }
    }
};
