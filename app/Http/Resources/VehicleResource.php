<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VehicleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return[
            'id'               => $this->id,
            'manufacturer'     => $this->manufacturer,
            'model'            => $this->model,
            'year'             => (int) $this->year,
            'vin' => $this->vin,
            'license_plate' => $this->license_plate,
            'battery_capacity' => (float) $this->battery_capacity,
            'max_ac_power_kw' => $this->max_ac_charging_power_kw,
            'max_dc_power_kw' => $this->max_dc_charging_power_kw,
            'connector_type'   => $this->connector_type,
            'is_default'       => (bool) $this->is_default,
            'created_at'       => $this->created_at?->toIso8601String(),
        ];
    }
}
