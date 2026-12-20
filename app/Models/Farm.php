<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Farm extends Model
{
    protected $fillable = [
        'user_id', 'farm_name', 'location', 'land_area', 'land_area_unit',
        'soil_type', 'irrigation_type', 'photo', 'notes',
    ];

    protected function casts(): array

    {
        return ['land_area' => 'decimal:2'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plantingCycles(): HasMany
    {
        return $this->hasMany(PlantingCycle::class);
    }
}