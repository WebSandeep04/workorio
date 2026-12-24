<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::connection('mysql')->hasTable('user_tenant_map')) {
            Schema::connection('mysql')->create('user_tenant_map', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tenant_id');
                $table->unsignedBigInteger('user_id');
                $table->string('email')->nullable()->index();
                $table->string('username')->nullable()->index();
                $table->timestamps();

                $table->unique(['tenant_id', 'user_id'], 'uq_utm_tenant_user');
            });
        }
    }

    public function down(): void
    {
        Schema::connection('mysql')->dropIfExists('user_tenant_map');
    }
};
