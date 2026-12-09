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

        if (!Schema::hasTable('demo_reschedule_requests')) {
            Schema::create('demo_reschedule_requests', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('demo_booking_id');
                $table->unsignedBigInteger('requested_by_user_id');
                $table->date('old_booking_date');
                $table->unsignedBigInteger('old_demo_slot_id');
                $table->date('new_booking_date');
                $table->unsignedBigInteger('new_demo_slot_id');
                $table->text('reason');
                $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->text('rejection_reason')->nullable();
                $table->timestamps();

                $table->index(['demo_booking_id', 'status'], 'idx_demo_resched_booking');
            });
        }
    }

    public function down(): void
    {
        if (Schema::getConnection()->getName() === 'mysql') {
            return;
        }

        Schema::dropIfExists('demo_reschedule_requests');
    }
};
