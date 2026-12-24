<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    protected $fillable = [
        'planting_cycle_id', 'category', 'expense_date', 'description',
        'quantity', 'unit', 'unit_price', 'amount', 'currency',
        'receipt_path', 'notes',
    ];

    protected function casts(): array
    {
        return ['expense_date' => 'date'];
    }

    protected static function booted(): void
    {
        static::saving(function (Expense $e) {
            if ($e->quantity !== null && $e->unit_price !== null) {
                $e->amount = $e->quantity * $e->unit_price;
            }
        });
    }

    public function plantingCycle(): BelongsTo
    {
        return $this->belongsTo(PlantingCycle::class);
    }
}