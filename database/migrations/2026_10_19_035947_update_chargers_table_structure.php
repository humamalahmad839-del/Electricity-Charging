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
        Schema::table('chargers', function (Blueprint $table) {
            // 1. التأكد من حذف عمود location_id القديم إن وجد
            if (Schema::hasColumn('chargers', 'location_id')) {
                $table->dropForeign(['location_id']);
                $table->dropColumn('location_id');
            }

            // 2. التأكد من وجود ربط صحيح مع جدول stations (المحطات)
            if (!Schema::hasColumn('chargers', 'station_id')) {
                $table->foreignId('station_id')->constrained('stations')->cascadeOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::table('chargers', function (Blueprint $table) {
            $table->dropForeign(['station_id']);
            $table->dropColumn('station_id');
            $table->foreignId('location_id')->nullable()->constrained('locations')->cascadeOnDelete();
        });
    }
};
