<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    protected $fillable = [
        'location_id',
        'name',

        'price_per_kwh',
        'status',
    ];

    protected $casts = [
        'price_per_kwh' => 'float',
    ];

    /**
     * المحطة تنتمي إلى موقع جغرافي معين[cite: 40, 54]
     */
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * المحطة تحتوي على أجهزة شحن (Chargers / EVSEs)[cite: 40, 54]
     */
    public function chargers()
    {
        return $this->hasMany(Charger::class);
    }
}
