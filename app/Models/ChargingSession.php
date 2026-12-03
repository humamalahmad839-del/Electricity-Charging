<?php

namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class ChargingSession extends Model
{

    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'actual_start_time',
        'actual_end_time',
        'current_soc',
        'target_soc',
        'energy_delivered_kwh',
        'actual_power_kw',
        'charging_status',
        'session_end_reason',
        'grace_period_end_time',
        'overstay_fee_accrued',
        'vacated_at',
        'final_cost',
    ];

    protected $casts = [
        'actual_start_time' => 'datetime',
        'actual_end_time' => 'datetime',
        'grace_period_end_time' => 'datetime',
        'vacated_at' => 'datetime',
        'current_soc' => 'decimal:2',
        'target_soc' => 'decimal:2',
        'energy_delivered_kwh' => 'decimal:2',
        'actual_power_kw' => 'decimal:2',
        'overstay_fee_accrued' => 'decimal:2',
        'final_cost' => 'decimal:2',
    ];

    // Relationships
    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }


   }
