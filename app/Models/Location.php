<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'name',
        'address',
        'city',
        'country',
        'latitude',
        'longitude',
        'postal_code',
        'timezone',
        'status',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
    ];



    public function stations()
    {
        return $this->hasMany(Station::class);
    }


    /**
     * العلاقة: الموقع يحتوي على عدة أجهزة شحن (Evses / Chargers)
     */
    // public function chargers()
    // {
    //     return $this->hasMany(Charger::class); // أو Evse::class حسب التسمية التي تفضلها
    // }
}
