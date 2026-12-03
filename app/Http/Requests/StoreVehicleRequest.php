<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVehicleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'manufacturer'     => ['required', 'string', 'max:100'],
            'model'            => ['required', 'string', 'max:100'],
            'year'             => ['required', 'integer', 'digits:4', 'min:1900', 'max:' . (date('Y') + 1)],
            'battery_capacity' => ['required', 'numeric', 'min:1', 'max:500'], // b kWh
            'max_ac_charging_power_kw' => ['nullable', 'numeric', 'min:0', 'max:350'],
            'max_dc_charging_power_kw' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'vin' => ['nullable', 'string', 'max:17'],
            'license_plate' => ['nullable', 'string', 'max:20'],
            'connector_type'   => ['required', 'string', 'in:Type 2,CCS2,CHAdeMO,Tesla Supercharger'],
            'is_default'       => ['nullable', 'boolean'],
        ];
    }
}
