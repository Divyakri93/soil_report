<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SoilTestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'field_name'       => 'required|string|max:100',
            'location_address' => 'nullable|string|max:255',
            'lat'              => 'nullable|numeric|between:-90,90',
            'lng'              => 'nullable|numeric|between:-180,180',
            'ph_level'         => 'required|numeric|between:0,14',
            'nitrogen'         => 'required|numeric|min:0|max:1000',
            'phosphorus'       => 'required|numeric|min:0|max:500',
            'potassium'        => 'required|numeric|min:0|max:1000',
            'organic_matter'   => 'nullable|numeric|between:0,100',
            'moisture_content' => 'nullable|numeric|between:0,100',
            'test_date'        => 'required|date|before_or_equal:today',
            'notes'            => 'nullable|string|max:1000',
        ];
    }
}
