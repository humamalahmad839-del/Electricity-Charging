<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReservationRequest extends FormRequest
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
            
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'station_id' => ['required', 'exists:stations,id'],
            'current_soc_at_booking' => ['required', 'numeric', 'min:0', 'max:100'],
            'target_soc' => ['required', 'numeric', 'min:0', 'max:100', 'gt:current_soc_at_booking'], // شرط أن الهدف أكبر من الحالي
            'start_time' => ['required', 'date', 'after_or_equal:now'],
        ];
    }
}
