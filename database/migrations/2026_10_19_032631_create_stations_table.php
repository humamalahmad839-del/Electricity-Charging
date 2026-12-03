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
        Schema::create('stations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('location_id')->constrained('locations')->cascadeOnDelete(); // ربط المحطة بالموقع الجغرافي[cite: 40, 54]
            $table->string('name'); // اسم المحطة (مثل: Station #1 - Mall ABC Parking)
            
            $table->decimal('price_per_kwh', 10, 2)->default(0.40); // سعر الكيلوواط ساعي للمحطة[cite: 13, 31]
            $table->string('status')->default('active'); // active, maintenance, closed[cite: 33]
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stations');
    }
};
