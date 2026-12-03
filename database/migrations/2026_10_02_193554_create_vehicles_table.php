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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('vin')->nullable();
            $table->string('license_plate')->nullable();
            $table->string('manufacturer');
            $table->string('model');
            $table->unsignedSmallInteger('year');
            $table->decimal('battery_capacity', 8, 2); // e.g. 75.00 kWh
            $table->decimal('max_ac_charging_power_kw', 8, 2)->nullable();
            $table->decimal('max_dc_charging_power_kw', 8, 2)->nullable();
            $table->string('connector_type'); // e.g. Type 2, CCS, CHAdeMO
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
