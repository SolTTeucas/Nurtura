<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFarmRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route sudah di middleware auth
    }

    // Form frontend memakai farm_name, kontrak memakai name
    protected function prepareForValidation(): void
    {
        if ($this->has('farm_name') && ! $this->has('name')) {
            $this->merge(['name' => $this->input('farm_name')]);
        }
    }

    public function rules(): array
    {
        return [
            // Lahan
            'name' => ['required', 'string', 'max:150'],
            'location' => ['required', 'string', 'max:255'],
            'land_area' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'land_area_unit' => ['required', Rule::in(['ha', 'm2'])],
            'soil_type' => ['required', Rule::in([
                'Lempung', 'Andosol', 'Aluvial', 'Regosol',
                'Grumosol', 'Latosol', 'Mediteran', 'Lainnya',
            ])],
            'irrigation_type' => ['required', Rule::in([
                'Irigasi teknis', 'Irigasi setengah teknis', 'Irigasi sederhana',
                'Tadah hujan', 'Pompa', 'Lainnya',
            ])],
            'photo' => ['nullable', 'image', 'max:2048'],
            'notes' => ['nullable', 'string'],

            // Siklus tanam pertama
            'crop_name' => ['required', 'string', 'max:120'],
            'crop_variety' => ['nullable', 'string', 'max:120'],
            'planting_date' => ['required', 'date'],
            'planting_end_date' => ['nullable', 'date', 'after_or_equal:planting_date'],

            // Pupuk / pestisida (opsional, array)
            'inputs' => ['nullable', 'array'],
            'inputs.*.input_type' => ['required', Rule::in(['fertilizer', 'pesticide'])],
            'inputs.*.name' => ['required', 'string', 'max:150'],
            'inputs.*.quantity' => ['nullable', 'numeric', 'min:0'],
            'inputs.*.unit' => ['nullable', 'string', 'max:20'],
            'inputs.*.notes' => ['nullable', 'string'],

            // Estimasi panen (Step 3, opsional)
            'harvest_schedule.start_date' => ['nullable', 'date', 'after_or_equal:planting_date'],
            'harvest_schedule.end_date' => ['nullable', 'date', 'after_or_equal:harvest_schedule.start_date'],
            'harvest_schedule.expected_yield' => ['nullable', 'numeric', 'min:0'],
            'harvest_schedule.unit' => ['nullable', Rule::in(['kg', 'ton', 'kuintal', 'ikat', 'buah'])],
            'harvest_schedule.notes' => ['nullable', 'string'],
        ];
    }
}