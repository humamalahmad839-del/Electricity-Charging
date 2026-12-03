<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChargerRequest extends FormRequest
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
        $chargerId = $this->route('charger') ? $this->route('charger')->id : null;

        return [
            'station_id' => ['required', 'exists:stations,id'],
            'manufacturer' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'serial_number' => ['required', 'string', 'max:255', 'unique:chargers,serial_number,' . $chargerId],
            'firmware_version' => ['nullable', 'string', 'max:100'],
            'max_power_kw' => ['required', 'numeric', 'min:0'],
            'status' => ['nullable', 'string', 'in:active,maintenance,offline,Reserved'],
        ];
    }
}
