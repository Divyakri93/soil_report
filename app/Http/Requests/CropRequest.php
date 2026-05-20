<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CropRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'crop_name'       => 'required|string|max:100',
            'crop_type'       => 'required|in:cereal,vegetable,fruit,legume,oilseed',
            'field_area'      => 'required|numeric|min:0.1|max:10000',
            'planting_date'   => 'required|date',
            'expected_harvest'=> 'required|date|after:planting_date',
            'soil_test_id'    => 'required|string',
            'growth_stage'    => 'required|string|max:100',
            'status'          => 'nullable|in:active,completed,failed',
        ];
    }
}
