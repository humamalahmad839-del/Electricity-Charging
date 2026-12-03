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
        Schema::create('charging_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained()->cascadeOnDelete();

            // أوقات الجلسة
            $table->timestamp('actual_start_time');
            $table->timestamp('actual_end_time')->nullable();

            // نسب الشحن والطاقة
            $table->decimal('current_soc', 5, 2);
            $table->decimal('target_soc', 5, 2);
            $table->decimal('energy_delivered_kwh', 8, 2)->default(0.00);
            $table->decimal('actual_power_kw', 8, 2);

            // حالات الجلسة وأسباب الإيقاف
            $table->string('charging_status')->default('InProgress'); // InProgress, Completed
            $table->string('session_end_reason')->nullable(); // TargetReached, ManagerStop, UserStop

            // فترة السماح ورسوم التأخير
            $table->timestamp('grace_period_end_time')->nullable();
            $table->decimal('overstay_fee_accrued', 10, 2)->default(0.00);
            $table->timestamp('vacated_at')->nullable();

            // التكلفة النهائية
            $table->decimal('final_cost', 10, 2)->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('charging_sessions');
    }
};
