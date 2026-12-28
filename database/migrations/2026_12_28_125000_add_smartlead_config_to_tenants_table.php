<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::connection('mysql')->hasTable('tenants')) {
            return;
        }

        Schema::connection('mysql')->table('tenants', function (Blueprint $table) {
            if (!Schema::connection('mysql')->hasColumn('tenants', 'is_smartlead_enabled')) {
                $table->boolean('is_smartlead_enabled')->default(false)->after('is_sales_enabled');
            }
            if (!Schema::connection('mysql')->hasColumn('tenants', 'smartlead_webhook_secret')) {
                $table->string('smartlead_webhook_secret', 255)->nullable()->after('is_smartlead_enabled');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::connection('mysql')->hasTable('tenants')) {
            return;
        }

        Schema::connection('mysql')->table('tenants', function (Blueprint $table) {
            if (Schema::connection('mysql')->hasColumn('tenants', 'smartlead_webhook_secret')) {
                $table->dropColumn('smartlead_webhook_secret');
            }
            if (Schema::connection('mysql')->hasColumn('tenants', 'is_smartlead_enabled')) {
                $table->dropColumn('is_smartlead_enabled');
            }
        });
    }
};
