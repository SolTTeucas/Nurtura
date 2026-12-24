<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'planting_cycle_id' => ['required', 'integer', 'exists:planting_cycles,id'],
            'phase_key' => ['nullable', 'string', 'max:50'],
            'activity_type' => ['required', 'string', 'max:80'],
            'activity_date' => ['required', 'date'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'quantity' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'unit' => ['nullable', 'string', 'max:30'],
        ];
    }
}