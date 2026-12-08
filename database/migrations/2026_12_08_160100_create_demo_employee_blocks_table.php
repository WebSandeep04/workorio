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

        if (!Schema::hasTable('demo_employee_blocks')) {
            Schema::create('demo_employee_blocks', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('demo_employee_id');
                $table->date('block_date');
                $table->unsignedBigInteger('demo_slot_id')->nullable(); // NULL = full day busy
                $table->string('reason')->nullable();
                $table->timestamps();

                $table->index(['demo_employee_id', 'block_date', 'demo_slot_id'], 'idx_demo_emp_block');
            });
        }
    }

    public function down(): void
    {
        if (Schema::getConnection()->getName() === 'mysql') {
            return;
        }

        Schema::dropIfExists('demo_employee_blocks');
    }
};
