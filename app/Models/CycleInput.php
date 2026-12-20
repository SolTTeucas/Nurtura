<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CycleInput extends Model
{
    protected $fillable = ['planting_cycle_id', 'input_type', 'name', 'quantity', 'unit', 'notes'];

    public function plantingCycle(): BelongsTo
    {
        return $this->belongsTo(PlantingCycle::class);
    }
}