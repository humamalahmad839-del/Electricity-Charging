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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
            $table->foreignId('station_id')->constrained('stations')->cascadeOnDelete();
            $table->foreignId('charger_id')->constrained('chargers')->cascadeOnDelete();
            $table->foreignId('connector_id')->constrained('connectors')->cascadeOnDelete();

            $table->dateTime('start_time');
            $table->dateTime('arrival_deadline'); // start_time + 10 minutes مهلة الوصول
            $table->decimal('current_soc_at_booking', 5, 2); // نسبة الشحن عند الحجز
            $table->integer('target_soc'); // نسبة الشحن المستهدفة
            $table->decimal('energy_required_kwh', 10, 2); // الطاقة المطلوبة kWh
            $table->decimal('estimated_duration_min', 5, 2); // المدة التقديرية بالدقائق
            $table->dateTime('estimated_end_time'); // وقت الانتهاء التقديري

            $table->string('status')->default('Confirmed'); // Confirmed, Cancelled, NoShow, Completed
            $table->string('cancelled_by')->nullable(); // User, System, Manager
            $table->string('cancellation_reason')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
