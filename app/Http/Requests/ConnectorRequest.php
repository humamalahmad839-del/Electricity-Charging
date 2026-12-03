<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConnectorRequest extends FormRequest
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
            'charger_id' => ['required', 'exists:chargers,id'],
            'connector_number' => ['required', 'integer', 'min:1'],
            'connector_type' => ['required', 'string', 'max:50'],
            'power_type' => ['required', 'string', 'in:AC,DC'],
            'max_power_kw' => ['required', 'numeric', 'min:0'],
            'status' => ['nullable', 'string', 'in:AVAILABLE,CHARGING,FAULTED,MAINTENANCE'],
        ];
    }
}
