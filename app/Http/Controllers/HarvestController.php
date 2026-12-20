<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHarvestRequest;
use App\Models\Harvest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class HarvestController extends Controller
{
    // Hanya panen milik user yang login (siklus -> lahan -> user)
    private function ownedHarvests(Request $request)
    {
        return Harvest::whereHas('plantingCycle.farm', fn ($q) => $q->where('user_id', $request->user()->id));
    }

    public function index(Request $request)
    {
        $request->validate(['planting_cycle_id' => ['nullable', 'integer']]);

        $harvests = $this->ownedHarvests($request)
            ->with(['plantingCycle:id,farm_id,crop_name,crop_variety', 'plantingCycle.farm:id,name'])
            ->when($request->planting_cycle_id, fn ($q, $v) => $q->where('planting_cycle_id', $v))
            ->orderByDesc('harvest_date')
            ->paginate(20)
            ->withQueryString();

        if ($request->wantsJson() || $request->boolean('json')) {
            return response()->json($harvests);
        }

        return view('harvests.index', compact('harvests'));
    }

    public function store(StoreHarvestRequest $request)
    {
        $data = $request->validated();

        $owned = $request->user()->farms()
            ->whereHas('plantingCycles', fn ($q) => $q->where('id', $data['planting_cycle_id']))
            ->exists();
        abort_unless($owned, 403, 'Siklus tanam bukan milik Anda.');

        $harvest = Harvest::create($data);

        if ($request->wantsJson()) {
            return response()->json($harvest, 201);
        }

        return redirect('/backend/harvests')->with('status', 'Hasil panen disimpan.');
    }

    public function show(Request $request, int $id)
    {
        $harvest = $this->ownedHarvests($request)
            ->with(['plantingCycle.farm:id,name', 'sales'])
            ->findOrFail($id);

        if ($request->wantsJson() || $request->boolean('json')) {
            return response()->json($harvest);
        }

        return view('harvests.show', compact('harvest'));
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'harvest_date' => ['required', 'date'],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:9999999999'],
            'unit' => ['required', 'string', 'max:30'],
            'quality_grade' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        $harvest = DB::transaction(function () use ($request, $id, $data) {
            $harvest = $this->ownedHarvests($request)->lockForUpdate()->findOrFail($id);

            $sold = round((float) $harvest->sales()->sum('quantity_sold'), 2);
            if (round((float) $data['quantity'], 2) < $sold) {
                throw ValidationException::withMessages([
                    'quantity' => "Jumlah panen tidak boleh kurang dari yang sudah terjual ({$sold} {$harvest->unit}).",
                ]);
            }

            $harvest->update($data);

            return $harvest;
        });

        return $request->wantsJson()
            ? response()->json($harvest->fresh())
            : redirect('/backend/harvests')->with('status', 'Hasil panen diperbarui.');
    }

    public function destroy(Request $request, int $id)
    {
        DB::transaction(function () use ($request, $id) {
            $harvest = $this->ownedHarvests($request)->lockForUpdate()->findOrFail($id);

            if ($harvest->sales()->exists()) {
                throw ValidationException::withMessages([
                    'harvest' => 'Panen yang sudah punya penjualan tidak bisa dihapus.',
                ]);
            }

            $harvest->delete();
        });

        return $request->wantsJson()
            ? response()->noContent()
            : redirect('/backend/harvests')->with('status', 'Hasil panen dihapus.');
    }
}