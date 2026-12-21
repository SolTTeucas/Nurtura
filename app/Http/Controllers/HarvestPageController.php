<?php

namespace App\Http\Controllers;

use App\Models\Harvest;
use App\Models\Sale;
use Illuminate\Http\Request;

class HarvestPageController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $harvests = Harvest::whereHas('plantingCycle.farm', fn ($q) => $q->where('user_id', $userId))
            ->with('plantingCycle.farm')
            ->orderByDesc('harvest_date')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Harvest $h) => [
                'id' => $this->code('PN', $h->id),
                'farm' => $h->plantingCycle->farm->name,
                'cycle' => $this->cycleLabel($h->plantingCycle),
                'date' => $h->harvest_date->toDateString(),
                'quantity' => (float) $h->quantity,
                'unit' => $h->unit,
                'quality' => $h->quality_grade ?: '-',
                'status' => $h->availability_status, // Tersedia | Terjual Sebagian | Terjual
            ])
            ->all();

        $sales = Sale::whereHas('harvest.plantingCycle.farm', fn ($q) => $q->where('user_id', $userId))
            ->with('harvest.plantingCycle.farm')
            ->orderByDesc('sale_date')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Sale $s) => [
                'id' => $this->code('JL', $s->id),
                'harvest_id' => $this->code('PN', $s->harvest_id),
                'farm' => $s->harvest->plantingCycle->farm->name,
                'buyer' => $s->buyer_name ?: '-',
                'date' => $s->sale_date->toDateString(),
                'quantity' => (float) $s->quantity_sold,
                'unit' => $s->harvest->unit,
                'price' => (float) $s->unit_price,
                'total' => (float) $s->gross_amount,
                'status' => $s->payment_status === 'paid' ? 'Lunas' : 'Belum Lunas',
            ])
            ->all();

        return view('harvest.index', compact('harvests', 'sales'));
    }

    private function code(string $prefix, int $id): string
    {
        return sprintf('%s-%03d', $prefix, $id);
    }

    private function cycleLabel($cycle): string
    {
        return $cycle->crop_variety
            ? "{$cycle->crop_name} - {$cycle->crop_variety}"
            : $cycle->crop_name;
    }
}