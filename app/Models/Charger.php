<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Charger extends Model
{
    protected $fillable = [
        'station_id',
        'manufacturer',
        'model',
        'serial_number',
        'firmware_version',
        'max_power_kw',
        'status',
    ];

    protected $casts = [
        'max_power_kw' => 'float',
    ];


    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    /**
     * الشاحن يحتوي على عدة مقابض / كابلات (Connectors)
     */
    public function connectors()
    {
        return $this->hasMany(Connector::class);
    }


    public function getComputedStatusAttribute(): string
    {
        // 1. إذا كان الشاحن الأساسي مفصولاً أو تحت الصيانة، فالحالة محسومة فوراً
        if (in_array($this->status, ['offline', 'maintenance'])) {
            return $this->status; // 'offline' أو 'maintenance'
        }

        $connectors = $this->connectors;

        if ($connectors->isEmpty()) {
            return 'active';
        }

        // 2. إذا كان أي مقبس يشحن حالياً
        if ($connectors->contains(fn($c) => strtoupper($c->status) === 'CHARGING')) {
            return 'reserved';
        }

        // 3. إذا كان أي مقبس محجوزاً
        if ($connectors->contains(fn($c) => strtoupper($c->status) === 'RESERVED')) {
            return 'reserved';
        }

        // 4. إذا كانت كل المقابس معطلة أو صيانة
        $allUnavailable = $connectors->every(fn($c) => in_array(strtoupper($c->status), ['MAINTENANCE', 'FAULTED']));
        if ($allUnavailable) {
            return 'maintenance';
        }

        // 5. الافتراضي: الشاحن يعمل وفيه مقابس متاحة
        return 'active';
    }
}
