<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFarmRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Route sudah dilindungi middleware auth.
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('farm_name') && ! $this->has('name')) {
            $this->merge([
                'name' => $this->input('farm_name'),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            // Informasi lahan
            'name' => ['required', 'string', 'max:150'],
            'location' => ['required', 'string', 'max:255'],
            'land_area' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'land_area_unit' => ['required', Rule::in(['ha', 'm2'])],

            'soil_type' => ['required', Rule::in([
                'Lempung', 'Andosol', 'Aluvial', 'Regosol',
                'Grumosol', 'Latosol', 'Mediteran', 'Lainnya',
            ])],

            'irrigation_type' => ['required', Rule::in([
                'Irigasi teknis', 'Irigasi setengah teknis',
                'Irigasi sederhana', 'Tadah hujan',
                'Pompa', 'Lainnya',
            ])],

            'photo' => ['nullable', 'image', 'max:2048'],
            'notes' => ['nullable', 'string'],

            // Siklus tanam pertama
            'crop_name' => ['required', 'string', 'max:120'],
            'crop_variety' => ['nullable', 'string', 'max:120'],
            'planting_date' => ['required', 'date'],
            'planting_end_date' => [
                'nullable',
                'date',
                'after_or_equal:planting_date',
            ],

            // Pupuk dan pestisida
            'inputs' => ['nullable', 'array'],
            'inputs.*.input_type' => [
                'required',
                Rule::in(['fertilizer', 'pesticide']),
            ],
            'inputs.*.name' => ['required', 'string', 'max:150'],
            'inputs.*.quantity' => ['nullable', 'numeric', 'min:0'],
            'inputs.*.unit' => ['nullable', 'string', 'max:20'],
            'inputs.*.notes' => ['nullable', 'string'],

            // Beberapa estimasi panen (format baru)
            'harvest_schedules' => ['nullable', 'array'],
            'harvest_schedules.*.start_date' => [
                'nullable',
                'date',
                'after_or_equal:planting_date',
            ],
            'harvest_schedules.*.end_date' => [
                'nullable',
                'date',
                'after_or_equal:harvest_schedules.*.start_date',
            ],
            'harvest_schedules.*.expected_yield' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'harvest_schedules.*.unit' => [
                'nullable',
                Rule::in(['kg', 'ton', 'kuintal', 'ikat', 'buah']),
            ],
            'harvest_schedules.*.notes' => [
                'nullable',
                'string',
            ],

            // Kompatibilitas jadwal panen tunggal (format lama)
            'harvest_schedule' => ['nullable', 'array'],
            'harvest_schedule.start_date' => [
                'required_with:harvest_schedule',
                'date',
                'after_or_equal:planting_date',
            ],
            'harvest_schedule.end_date' => [
                'nullable',
                'date',
                'after_or_equal:harvest_schedule.start_date',
            ],
            'harvest_schedule.expected_yield' => [
                'required_with:harvest_schedule',
                'numeric',
                'gt:0',
            ],
            'harvest_schedule.unit' => [
                'required_with:harvest_schedule',
                Rule::in(['kg', 'ton', 'kuintal', 'ikat', 'buah']),
            ],
            'harvest_schedule.notes' => ['nullable', 'string'],
        ];
    }
}
