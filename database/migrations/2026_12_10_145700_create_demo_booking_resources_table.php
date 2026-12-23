<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getName() === 'mysql') {
            return;
        }

        if (!Schema::hasTable('demo_booking_resources')) {
            Schema::create('demo_booking_resources', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('demo_booking_id');
                $table->unsignedBigInteger('demo_employee_id');
                $table->timestamps();

                $table->unique(['demo_booking_id', 'demo_employee_id'], 'uq_booking_resource');
                $table->index('demo_employee_id', 'idx_dbr_emp');

                $table->foreign('demo_booking_id', 'fk_dbr_booking')
                    ->references('id')->on('demo_bookings')->onDelete('cascade');
                $table->foreign('demo_employee_id', 'fk_dbr_employee')
                    ->references('id')->on('employees')->onDelete('cascade');
            });

            DB::statement('
                INSERT IGNORE INTO demo_booking_resources (demo_booking_id, demo_employee_id, created_at, updated_at)
                SELECT id, demo_employee_id, created_at, updated_at
                FROM demo_bookings
                WHERE demo_employee_id IS NOT NULL
            ');
        }
    }

    public function down(): void
    {
        if (Schema::getConnection()->getName() === 'mysql') {
            return;
        }

        Schema::dropIfExists('demo_booking_resources');
    }
};
