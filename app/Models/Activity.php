<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    protected $fillable = [
        'planting_cycle_id', 'phase_key', 'activity_type', 'activity_date',
        'title', 'description', 'quantity', 'unit',
    ];

    protected function casts(): array
    {
        return ['activity_date' => 'date'];
    }

    public function plantingCycle(): BelongsTo
    {
        return $this->belongsTo(PlantingCycle::class);
    }
}