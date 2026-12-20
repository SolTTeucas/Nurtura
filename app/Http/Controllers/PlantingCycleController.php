<?php

namespace App\Http\Controllers;

use App\Models\PlantingCycle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PlantingCycleController extends Controller
{
    public const STATUSES = ['planned', 'active', 'completed', 'cancelled'];

    // Hanya siklus milik user yang login (siklus -> lahan -> user)
    private function ownedCycles(Request $request)
    {
        return PlantingCycle::whereHas('farm', fn ($q) => $q->where('user_id', $request->user()->id));
    }

    public function store(Request $request, int $farmId)
    {
        $farm = $request->user()->farms()->findOrFail($farmId); // bukan milik user -> 404

        $data = $request->validate([
            'crop_name' => ['required', 'string', 'max:120'],
            'crop_variety' => ['nullable', 'string', 'max:120'],
            'planting_date' => ['required', 'date'],
            'planting_end_date' => ['nullable', 'date', 'after_or_equal:planting_date'],
            'status' => ['nullable', Rule::in(self::STATUSES)],
            'notes' => ['nullable', 'string'],
        ]);

        $data['status'] ??= Carbon::parse($data['planting_date'])->isFuture() ? 'planned' : 'active';

        $cycle = $farm->plantingCycles()->create($data);

        if ($request->wantsJson()) {
            return response()->json($cycle, 201);
        }

        return redirect('/backend/farms/'.$farm->id)->with('status', 'Siklus tanam ditambahkan.');
    }

    public function show(Request $request, int $id)
    {
        $cycle = $this->ownedCycles($request)
            ->with(['farm:id,name', 'inputs', 'harvestSchedules', 'activities', 'harvests'])
            ->withSum('expenses', 'amount')
            ->findOrFail($id);

        if ($request->wantsJson() || $request->boolean('json')) {
            return response()->json($cycle);
        }

        return view('farms.show', ['farmId' => $cycle->farm_id, 'cycle' => $cycle]);
    }

    public function update(Request $request, int $id)
    {
        $cycle = $this->ownedCycles($request)->findOrFail($id);

        $data = $request->validate([
            'crop_name' => ['required', 'string', 'max:120'],
            'crop_variety' => ['nullable', 'string', 'max:120'],
            'planting_date' => ['required', 'date'],
            'planting_end_date' => ['nullable', 'date', 'after_or_equal:planting_date'],
            'actual_end_date' => ['nullable', 'date', 'after_or_equal:planting_date'],
            'status' => ['required', Rule::in(self::STATUSES)],
            'notes' => ['nullable', 'string'],
        ]);

        $cycle->update($data);

        return $request->wantsJson()
            ? response()->json($cycle->fresh())
            : redirect('/backend/farms/'.$cycle->farm_id)->with('status', 'Siklus tanam diperbarui.');
    }

    public function destroy(Request $request, int $id)
    {
        $farmId = DB::transaction(function () use ($request, $id) {
            $cycle = $this->ownedCycles($request)->lockForUpdate()->findOrFail($id);

            // data historis dilindungi: siklus bertransaksi tidak boleh dihapus
            if ($cycle->expenses()->exists() || $cycle->harvests()->exists() || $cycle->activities()->exists()) {
                throw ValidationException::withMessages([
                    'cycle' => 'Siklus yang sudah memiliki pengeluaran, aktivitas, atau panen tidak bisa dihapus. Ubah statusnya menjadi cancelled.',
                ]);
            }

            // data rencana ikut dihapus
            $cycle->inputs()->delete();
            $cycle->harvestSchedules()->delete();
            $cycle->delete();

            return $cycle->farm_id;
        });

        return $request->wantsJson()
            ? response()->noContent()
            : redirect('/backend/farms/'.$farmId)->with('status', 'Siklus tanam dihapus.');
    }
}