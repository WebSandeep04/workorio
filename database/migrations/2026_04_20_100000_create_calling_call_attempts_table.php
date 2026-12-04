<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Only run for tenant databases
        if (Schema::getConnection()->getName() === 'mysql') {
            return;
        }

        Schema::create('calling_call_attempts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('calling_id')->index();
            $table->unsignedBigInteger('calling_campaign_id')->nullable()->index();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('phone_number', 30);
            $table->string('device_id')->nullable()->index();
            $table->string('attempt_uuid', 64)->unique();
            
            // Call lifecycle status: initiated, dialing, active, disconnected, unanswered, failed, unknown
            $table->string('status', 30)->default('initiated')->index();
            
            // Timestamps
            $table->timestamp('initiated_at')->nullable()->index();
            $table->timestamp('dialing_at')->nullable();
            $table->timestamp('answered_at')->nullable();
            $table->timestamp('disconnected_at')->nullable();
            $table->unsignedInteger('duration_seconds')->default(0);
            
            // Tracking fidelity
            // tracking_source: native_incall (InCallService/Telecom), telephony_fallback (TelephonyManager), manual
            $table->string('tracking_source', 50)->default('native_incall');
            // verification_status: verified (carrier confirmed active answer), unverified, failed
            $table->string('verification_status', 30)->default('unverified')->index();
            $table->string('disconnect_cause', 100)->nullable();
            
            // Audit metadata
            $table->json('metadata')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('calling_id')->references('id')->on('callings')->onDelete('cascade');
            $table->foreign('calling_campaign_id')->references('id')->on('calling_campaigns')->onDelete('set null');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::getConnection()->getName() === 'mysql') {
            return;
        }

        Schema::dropIfExists('calling_call_attempts');
    }
};
