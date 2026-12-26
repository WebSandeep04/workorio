<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('demo_agendas') && !Schema::hasColumn('demo_agendas', 'whatsapp_template_name')) {
            Schema::table('demo_agendas', function (Blueprint $table) {
                $table->string('whatsapp_template_name')->nullable()->after('description');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('demo_agendas') && Schema::hasColumn('demo_agendas', 'whatsapp_template_name')) {
            Schema::table('demo_agendas', function (Blueprint $table) {
                $table->dropColumn('whatsapp_template_name');
            });
        }
    }
};
