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

        if (!Schema::hasTable('demo_bookings')) {
            Schema::create('demo_bookings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('demo_employee_id');
                $table->unsignedBigInteger('booked_by_user_id');
                $table->unsignedBigInteger('demo_slot_id');
                $table->string('source_type', 100)->nullable();
                $table->unsignedBigInteger('source_id')->nullable();
                $table->date('booking_date');
                $table->string('client_name')->nullable();
                $table->string('client_phone', 50)->nullable();
                $table->string('title');
                $table->text('notes')->nullable();
                $table->string('meeting_link', 500)->nullable();
                $table->enum('status', ['scheduled', 'completed', 'cancelled'])->default('scheduled');
                $table->text('cancel_reason')->nullable();
                $table->timestamps();

                $table->index(['demo_employee_id', 'booking_date', 'demo_slot_id'], 'idx_demo_booking_slot');
                $table->index(['booked_by_user_id', 'booking_date'], 'idx_demo_booking_user');
            });
        }
    }

    public function down(): void
    {
        if (Schema::getConnection()->getName() === 'mysql') {
            return;
        }

        Schema::dropIfExists('demo_bookings');
    }
};
