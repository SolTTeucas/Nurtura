<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    protected $fillable = [
        'planting_cycle_id', 'category', 'expense_date', 'item_name',
        'quantity', 'unit', 'unit_price', 'receipt', 'notes',
    ];

    protected function casts(): array
    {
        return ['expense_date' => 'date'];
    }

    public function plantingCycle(): BelongsTo
    {
        return $this->belongsTo(PlantingCycle::class);
    }

    public function getTotalAttribute(): float
    {
        return (float) $this->quantity * (float) $this->unit_price;
    }
}