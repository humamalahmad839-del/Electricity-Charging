<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'user_id',
        'vehicle_id',
        'station_id',
        'charger_id',
        'connector_id',
        'start_time',
        'arrival_deadline',
        'current_soc_at_booking',
        'target_soc',
        'energy_required_kwh',
        'estimated_duration_min',
        'estimated_end_time',
        'status',
        'cancelled_by',
        'cancellation_reason',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'arrival_deadline' => 'datetime',
        'estimated_end_time' => 'datetime',
        'current_soc_at_booking' => 'float',
        'target_soc' => 'float',
        'energy_required_kwh' => 'float',
        'estimated_duration_min' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    public function charger()
    {
        return $this->belongsTo(Charger::class);
    }

    public function connector()
    {
        return $this->belongsTo(Connector::class);
    }
}
