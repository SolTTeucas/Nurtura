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

    public function inputs(): HasMany
    {
        return $this->hasMany(CycleInput::class);
    }

    public function fertilizers(): HasMany
    {
        return $this->inputs()->where('input_type', 'fertilizer');
    }

    public function pesticides(): HasMany
    {
        return $this->inputs()->where('input_type', 'pesticide');
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function harvestSchedules(): HasMany
    {
        return $this->hasMany(HarvestSchedule::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function harvests(): HasMany
    {
        return $this->hasMany(Harvest::class);
    }

    // Total biaya siklus = jumlah kolom amount semua pengeluaran
    public function getTotalExpensesAttribute(): float
    {
        return (float) $this->expenses()->sum('amount');
    }
}