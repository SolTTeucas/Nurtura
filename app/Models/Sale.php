<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sale extends Model
{
    protected $fillable = [
        'harvest_id', 'sale_date', 'quantity_sold', 'unit_price', 'gross_amount',
        'buyer_name', 'payment_status', 'paid_amount', 'notes',
    ];

    protected function casts(): array
    {
        return ['sale_date' => 'date'];
    }

    protected static function booted(): void
    {
        static::saving(function (Sale $s) {
            $s->gross_amount = $s->quantity_sold * $s->unit_price; // selalu dihitung ulang
        });
    }

    public function harvest(): BelongsTo
    {
        return $this->belongsTo(Harvest::class);
    }
}