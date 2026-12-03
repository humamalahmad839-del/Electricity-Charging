<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LocationRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'], // اسم الموقع[cite: 29]
            'address' => ['required', 'string', 'max:255'], // العنوان[cite: 29]
            'city' => ['required', 'string', 'max:100'], // المدينة[cite: 29]
            'country' => ['required', 'string', 'max:100'], // الدولة[cite: 29]
            'latitude' => ['required', 'numeric', 'between:-90,90'], // خط العرض[cite: 29]
            'longitude' => ['required', 'numeric', 'between:-180,180'], // خط الطول[cite: 29]
            'postal_code' => ['nullable', 'string', 'max:20'], // الرمز البريدي[cite: 29]
            'timezone' => ['nullable', 'string', 'max:50'], // المنطقة الزمنية[cite: 29]
            'status' => ['nullable', 'string', 'in:active,inactive,maintenance'], // حالة الموقع[cite: 29]
        ];
    }
}
