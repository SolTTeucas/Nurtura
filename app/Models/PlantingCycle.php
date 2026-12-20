<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlantingCycle extends Model
{
    protected $fillable = [
        'farm_id', 'crop_name', 'crop_variety', 'planting_date',
        'planting_end_date', 'actual_end_date', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'planting_date' => 'date',
            'planting_end_date' => 'date',
            'actual_end_date' => 'date',
        ];
    }

    public function farm(): BelongsTo
    {
        return $this->belongsTo(Farm::class);
    }

    public function fertilizers(): HasMany
    {
        return $this->hasMany(CycleFertilizer::class);
    }

    public function pesticides(): HasMany
    {
        return $this->hasMany(CyclePesticide::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    // Total biaya siklus = jumlah (quantity x unit_price) semua pengeluaran
    public function getTotalExpensesAttribute(): float
    {
        return (float) $this->expenses->sum(fn ($e) => $e->quantity * $e->unit_price);
    }
}