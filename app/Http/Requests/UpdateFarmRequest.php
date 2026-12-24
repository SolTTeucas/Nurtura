<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFarmRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'location' => ['required', 'string', 'max:255'],
            'land_area' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'land_area_unit' => ['required', Rule::in(['ha', 'm2'])],

            'soil_type' => ['required', Rule::in([
                'Lempung',
                'Andosol',
                'Aluvial',
                'Regosol',
                'Grumosol',
                'Latosol',
                'Mediteran',
                'Lainnya',
            ])],

            'irrigation_type' => ['required', Rule::in([
                'Irigasi teknis',
                'Irigasi setengah teknis',
                'Irigasi sederhana',
                'Tadah hujan',
                'Pompa',
                'Lainnya',
            ])],

            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
