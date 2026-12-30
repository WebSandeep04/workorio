<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('demo_bookings') && !Schema::hasColumn('demo_bookings', 'reminder_sent_at')) {
            Schema::table('demo_bookings', function (Blueprint $table) {
                $table->timestamp('reminder_sent_at')->nullable()->after('cancel_reason');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('demo_bookings') && Schema::hasColumn('demo_bookings', 'reminder_sent_at')) {
            Schema::table('demo_bookings', function (Blueprint $table) {
                $table->dropColumn('reminder_sent_at');
            });
        }
    }
};
