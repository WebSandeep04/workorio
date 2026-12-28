<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Category 1: Tenant-Only Migration
        if (Schema::getConnection()->getName() === 'mysql') {
            return;
        }

        if (!Schema::hasTable('external_lead_followups')) {
            return;
        }

        Schema::table('external_lead_followups', function (Blueprint $table) {
            if (!Schema::hasColumn('external_lead_followups', 'external_event_id')) {
                $table->string('external_event_id', 191)->nullable()->unique()->after('comment');
            }
        });
    }

    public function down(): void
    {
        if (Schema::getConnection()->getName() === 'mysql') {
            return;
        }

        if (!Schema::hasTable('external_lead_followups')) {
            return;
        }

        Schema::table('external_lead_followups', function (Blueprint $table) {
            if (Schema::hasColumn('external_lead_followups', 'external_event_id')) {
                $table->dropUnique(['external_event_id']);
                $table->dropColumn('external_event_id');
            }
        });
    }
};
