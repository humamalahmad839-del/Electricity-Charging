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
        Schema::create('connectors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('charger_id')->constrained('chargers')->cascadeOnDelete(); // ارتباطه بجهاز الشحن الأب
            $table->integer('connector_number'); // رقم المقبس (مثلاً: 1 أو 2)[cite: 10]
            $table->string('connector_type'); // نوع الموصل (مثل: CCS2, Type 2, CHAdeMO)[cite: 10]
            $table->string('power_type'); // نوع الطاقة (AC أو DC)[cite: 10]
            $table->decimal('max_power_kw', 8, 2); // أقصى قدرة للمقبس بالـ kW[cite: 10]
            $table->string('status')->default('AVAILABLE'); // الحالة اللحظية (AVAILABLE, CHARGING, FAULTED, MAINTENANCE)[cite: 12]
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('connectors');
    }
};
