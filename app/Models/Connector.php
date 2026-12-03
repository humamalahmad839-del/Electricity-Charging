<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Connector extends Model
{
    protected $fillable = [
        'charger_id',
        'connector_number',
        'connector_type',
        'power_type',
        'max_power_kw',
        'status',
    ];

    protected $casts = [
        'max_power_kw' => 'float',
        'connector_number' => 'integer',
    ];

    /**
     * المقبس ينتمي إلى جهاز شحن واحد (Charger / EVSE)
     */
    public function charger()
    {
        return $this->belongsTo(Charger::class);
    }
}
