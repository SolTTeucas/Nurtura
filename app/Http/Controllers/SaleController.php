<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Models\Harvest;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    private function ownedHarvests(Request $request)
    {
        return Harvest::whereHas('plantingCycle.farm', fn ($q) => $q->where('user_id', $request->user()->id));
    }

    // Penjualan milik user lewat panen -> siklus -> lahan
    private function ownedSales(Request $request)
    {
        return Sale::whereHas('harvest.plantingCycle.farm', fn ($q) => $q->where('user_id', $request->user()->id));
    }

    public function index(Request $request)
    {
        $request->validate(['harvest_id' => ['nullable', 'integer']]);

        $query = $this->ownedSales($request)
            ->with('harvest:id,planting_cycle_id,harvest_date,quantity,unit')
            ->when($request->harvest_id, fn ($q, $v) => $q->where('harvest_id', $v));

        $totalGross = (clone $query)->sum('gross_amount');
        $sales = $query->orderByDesc('sale_date')->paginate(20)->withQueryString();

        if ($request->wantsJson() || $request->boolean('json')) {
            return response()->json(['total_gross' => $totalGross, 'sales' => $sales]);
        }

        return view('harvests.index', compact('sales', 'totalGross'));
    }

    public function store(StoreSaleRequest $request, int $harvestId)
    {
        $data = $request->validated();

        $sale = DB::transaction(function () use ($request, $harvestId, $data) {
            // kunci baris panen: penjualan bersamaan untuk panen yang sama antre satu per satu
            $harvest = $this->ownedHarvests($request)->lockForUpdate()->findOrFail($harvestId);

            $this->assertWithinRemaining($harvest, (float) $data['quantity_sold'], null);

            $gross = round((float) $data['quantity_sold'] * (float) $data['unit_price'], 2);

            return $harvest->sales()->create([
                'sale_date' => $data['sale_date'],
                'quantity_sold' => $data['quantity_sold'],
                'unit_price' => $data['unit_price'],
                'buyer_name' => $data['buyer_name'] ?? null,
                'notes' => $data['notes'] ?? null,
            ] + $this->paymentFields($data, $gross)); // gross_amount dihitung di model Sale
        });

        if ($request->wantsJson()) {
            return response()->json($sale->load('harvest'), 201);
        }

        return redirect('/backend/harvests')->with('status', 'Penjualan disimpan.');
    }

    public function update(StoreSaleRequest $request, int $id)
    {
        $data = $request->validated();

        $sale = DB::transaction(function () use ($request, $id, $data) {
            $sale = $this->ownedSales($request)->findOrFail($id);

            // kunci panen induknya, lalu cek sisa dengan mengabaikan penjualan ini
            $harvest = Harvest::whereKey($sale->harvest_id)->lockForUpdate()->firstOrFail();
            $this->assertWithinRemaining($harvest, (float) $data['quantity_sold'], $sale->id);

            $gross = round((float) $data['quantity_sold'] * (float) $data['unit_price'], 2);

            $sale->update([
                'sale_date' => $data['sale_date'],
                'quantity_sold' => $data['quantity_sold'],
                'unit_price' => $data['unit_price'],
                'buyer_name' => $data['buyer_name'] ?? null,
                'notes' => $data['notes'] ?? null,
            ] + $this->paymentFields($data, $gross));

            return $sale;
        });

        return $request->wantsJson()
            ? response()->json($sale->fresh()->load('harvest'))
            : redirect('/backend/harvests')->with('status', 'Penjualan diperbarui.');
    }

    public function destroy(Request $request, int $id)
    {
        $this->ownedSales($request)->findOrFail($id)->delete();

        return $request->wantsJson()
            ? response()->noContent()
            : redirect('/backend/harvests')->with('status', 'Penjualan dihapus.');
    }

    // Jumlah dijual tidak boleh melebihi sisa panen
    private function assertWithinRemaining(Harvest $harvest, float $quantity, ?int $ignoreSaleId): void
    {
        $sold = (float) $harvest->sales()
            ->when($ignoreSaleId, fn ($q) => $q->where('id', '!=', $ignoreSaleId))
            ->sum('quantity_sold');

        $remaining = round((float) $harvest->quantity - $sold, 2);

        if (round($quantity, 2) > $remaining) {
            throw ValidationException::withMessages([
                'quantity_sold' => "Jumlah melebihi sisa panen ({$remaining} {$harvest->unit}).",
            ]);
        }
    }

    // paid -> paid_amount = total; unpaid -> kosong; partially_paid -> wajib 0 < paid < total
    private function paymentFields(array $data, float $gross): array
    {
        $status = $data['payment_status'] ?? 'unpaid';
        $paid = isset($data['paid_amount']) ? (float) $data['paid_amount'] : null;

        if ($status === 'paid') {
            $paid = $gross;
        } elseif ($status === 'unpaid') {
            $paid = null;
        } elseif ($paid === null || $paid <= 0 || $paid >= $gross) {
            throw ValidationException::withMessages([
                'paid_amount' => 'Untuk pembayaran sebagian, isi jumlah terbayar lebih dari 0 dan kurang dari total penjualan.',
            ]);
        }

        return ['payment_status' => $status, 'paid_amount' => $paid];
    }
}