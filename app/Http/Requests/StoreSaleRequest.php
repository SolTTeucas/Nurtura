<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSaleRequest extends FormRequest
{
    public const PAYMENT_STATUSES = ['unpaid', 'partially_paid', 'paid'];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sale_date' => ['required', 'date'],
            'quantity_sold' => ['required', 'numeric', 'gt:0', 'max:9999999999'],
            'unit_price' => ['required', 'numeric', 'min:0', 'max:999999999999'],
            'buyer_name' => ['nullable', 'string', 'max:150'],
            'payment_status' => ['nullable', Rule::in(self::PAYMENT_STATUSES)],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ];
    }
}