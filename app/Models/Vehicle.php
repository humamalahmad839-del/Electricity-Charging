<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'user_id',
        'vin',
        'license_plate',
        'manufacturer',
        'model',
        'year',
        'battery_capacity',
        'max_ac_charging_power_kw',
        'max_dc_charging_power_kw',
        'connector_type',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'battery_capacity' => 'float',
        'year' => 'integer',
        'max_ac_charging_power_kw' => 'float',
        'max_dc_charging_power_kw' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function chargingSessions()
    {
        return $this->hasManyThrough(
                ChargingSession::class, // النموذج الهدف الذي نريد جلبه (الذي نأخذ منه $session->id وباقي حقول الجلسة)
                Reservation::class,     // النموذج الوسيط بين Vehicle و ChargingSession
                'vehicle_id',           // 1. المفتاح في الجدول الوسيط (reservations) الذي يطابق vehicles.id
                'reservation_id',       // 2. المفتاح في جدول الهدف (charging_sessions) الذي يطابق reservations.id
                'id',                   // 3. المفتاح الأساسي في جدول البداية (vehicles)
                'id'                    // 4. المفتاح الأساسي في الجدول الوسيط (reservations)
    );
    }

    public function calculateEffectivePower(float $chargerPowerKw, string $chargingType): float
    {
        $maxVehiclePower = strtolower($chargingType) === 'dc'
            ? $this->max_dc_charging_power_kw
            : $this->max_ac_charging_power_kw;

        if (!$maxVehiclePower || $maxVehiclePower <= 0) {
            return $chargerPowerKw;
        }

        return min($chargerPowerKw, $maxVehiclePower);
    }
}
