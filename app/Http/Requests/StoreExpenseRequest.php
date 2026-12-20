<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExpenseRequest extends FormRequest
{
    public const CATEGORIES = [
        'Benih', 'Pupuk', 'Pestisida', 'Tenaga Kerja', 'Pengolahan Lahan',
        'Irigasi', 'Peralatan', 'Transportasi', 'Lainnya',
    ];

    public function authorize(): bool
    {
        return true;
    }

    // Form frontend memakai item_name, kontrak memakai description
    protected function prepareForValidation(): void
    {
        $rows = collect($this->input('expenses', []))->map(function ($row) {
            if (is_array($row) && isset($row['item_name']) && ! isset($row['description'])) {
                $row['description'] = $row['item_name'];
            }
            return $row;
        })->all();

        $this->merge(['expenses' => $rows]);
    }

    public function rules(): array
    {
        return [
            'planting_cycle_id' => ['required', 'integer', 'exists:planting_cycles,id'],
            'expenses' => ['required', 'array', 'min:1'],
            'expenses.*.category' => ['required', Rule::in(self::CATEGORIES)],
            'expenses.*.expense_date' => ['required', 'date'],
            'expenses.*.description' => ['required', 'string', 'max:255'],
            'expenses.*.quantity' => ['required', 'numeric', 'gt:0'],
            'expenses.*.unit' => ['required', 'string', 'max:20'],
            'expenses.*.unit_price' => ['required', 'numeric', 'min:0'],
            'expenses.*.notes' => ['nullable', 'string'],
            'expenses.*.receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }
}