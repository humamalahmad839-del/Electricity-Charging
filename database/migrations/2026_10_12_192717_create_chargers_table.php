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
        Schema::create('chargers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('location_id')->constrained('locations')->cascadeOnDelete(); // ارتباطه بالموقع الجغرافي
            $table->string('manufacturer'); // الشركة المصنعة (مثل: ABB)[cite: 33, 35]
            $table->string('model'); // موديل الجهاز (مثل: Terra 360)[cite: 33, 35]
            $table->string('serial_number')->unique(); // الرقم التسلسلي الفريد[cite: 33, 35]
            $table->string('firmware_version')->nullable(); // إصدار الفيرموير[cite: 33, 35]
            $table->decimal('max_power_kw', 8, 2); // أقصى قدرة للشاحن بالـ kW[cite: 33, 35]
            $table->string('status')->default('active'); // حالة الشاحن (active, maintenance, offline)[cite: 33, 35]
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chargers');
    }
};
