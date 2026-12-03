<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'charging_session_id',
        'energy_cost',
        'overstay_fee',
        'total_amount',
        'payment_method',
        'status',
        'paid_at',
    ];

    protected $casts = [
        'energy_cost' => 'decimal:2',
        'overstay_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    // Relationships
    public function chargingSession()
    {
        return $this->belongsTo(ChargingSession::class);
    }
}
