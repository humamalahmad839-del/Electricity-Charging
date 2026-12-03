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
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم الموقع (مثل: مول ABC - موقف السيارات)[cite: 29, 30]
            $table->string('address'); // العنوان[cite: 29]
            $table->string('city'); // المدينة[cite: 29]
            $table->string('country'); // الدولة[cite: 29]
            $table->decimal('latitude', 10, 8); // خط العرض[cite: 29]
            $table->decimal('longitude', 11, 8); // خط الطول[cite: 29]
            $table->string('postal_code')->nullable(); // الرمز البريدي[cite: 29]
            $table->string('timezone')->default('UTC'); // المنطقة الزمنية[cite: 29]
            $table->string('status')->default('active'); // حالة الموقع (active, inactive, maintenance)[cite: 29]
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
