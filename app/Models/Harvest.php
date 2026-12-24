<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Harvest extends Model
{
    protected $fillable = [
        'planting_cycle_id', 'harvest_date', 'quantity', 'unit', 'quality_grade', 'notes',
    ];

    protected $appends = ['sold_quantity', 'remaining_quantity', 'availability_status'];

    protected function casts(): array
    {
        return ['harvest_date' => 'date'];
    }

    public function plantingCycle(): BelongsTo
    {
        return $this->belongsTo(PlantingCycle::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function getSoldQuantityAttribute(): float
    {
        return (float) $this->sales()->sum('quantity_sold');
    }

    public function getRemainingQuantityAttribute(): float
    {
        return (float) $this->quantity - $this->sold_quantity;
    }

    // Tersedia | Terjual Sebagian | Terjual
    public function getAvailabilityStatusAttribute(): string
    {
        if ($this->sold_quantity <= 0) {
            return 'Tersedia';
        }

        return $this->remaining_quantity <= 0 ? 'Terjual' : 'Terjual Sebagian';
    }
}