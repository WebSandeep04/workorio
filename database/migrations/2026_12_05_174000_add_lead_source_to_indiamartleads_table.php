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

        if (Schema::hasTable('indiamartleads') && !Schema::hasColumn('indiamartleads', 'lead_source')) {
            Schema::table('indiamartleads', function (Blueprint $table) {
                $table->string('lead_source', 100)->nullable()->after('query_type');
            });
        }
    }

    public function down(): void
    {
        // Skip migration on master db
        if (Schema::getConnection()->getName() === 'mysql') {
            return;
        }

        if (Schema::hasTable('indiamartleads') && Schema::hasColumn('indiamartleads', 'lead_source')) {
            Schema::table('indiamartleads', function (Blueprint $table) {
                $table->dropColumn('lead_source');
            });
        }
    }
};
