<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CycleFertilizer extends Model
{
    protected $fillable = ['planting_cycle_id', 'name', 'quantity', 'unit', 'notes'];

    public function plantingCycle(): BelongsTo
    {
        return $this->belongsTo(PlantingCycle::class);
    }
}