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

    // Only cycles belonging to the authenticated user.
    private function ownedCycles(Request $request)
    {
        return PlantingCycle::whereHas(
            'farm',
            fn ($q) => $q->where('user_id', $request->user()->id)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE CYCLE FORM
    |--------------------------------------------------------------------------
    */

    public function create(Request $request, int $farmId)
    {
        $farm = $request->user()->farms()->findOrFail($farmId);

        return view('cycles.create', compact('farm'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE NEW CYCLE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request, int $farmId)
    {
        $farm = $request->user()->farms()->findOrFail($farmId);

        $data = $request->validate([
            'crop_name' => ['required', 'string', 'max:120'],
            'crop_variety' => ['nullable', 'string', 'max:120'],
            'planting_date' => ['required', 'date'],
            'planting_end_date' => [
                'nullable',
                'date',
                'after_or_equal:planting_date',
            ],
            'status' => [
                'nullable',
                Rule::in(self::STATUSES),
            ],
            'notes' => ['nullable', 'string'],

            'inputs' => ['nullable', 'array'],
            'inputs.*.input_type' => [
                'required',
                Rule::in(['fertilizer', 'pesticide']),
            ],
            'inputs.*.name' => ['required', 'string', 'max:150'],
            'inputs.*.quantity' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999',
            ],
            'inputs.*.unit' => ['nullable', 'string', 'max:20'],
            'inputs.*.notes' => ['nullable', 'string'],

            'harvest_schedules' => ['nullable', 'array'],
            'harvest_schedules.*.start_date' => [
                'required',
                'date',
                'after_or_equal:planting_date',
            ],
            'harvest_schedules.*.end_date' => [
                'nullable',
                'date',
                'after_or_equal:harvest_schedules.*.start_date',
            ],
            'harvest_schedules.*.expected_yield' => [
                'required',
                'numeric',
                'gt:0',
                'max:9999999999',
            ],
            'harvest_schedules.*.unit' => [
                'required',
                'string',
                'max:20',
            ],
            'harvest_schedules.*.notes' => [
                'nullable',
                'string',
            ],
        ]);

        $cycle = DB::transaction(function () use ($farm, $data) {

            // Use an explicitly supplied valid status, or determine it automatically.
            $status = $data['status'] ?? (
                Carbon::parse($data['planting_date'])->isFuture()
                    ? 'planned'
                    : 'active'
            );

            $cycle = $farm->plantingCycles()->create([
                'crop_name' => $data['crop_name'],
                'crop_variety' => $data['crop_variety'] ?? null,
                'planting_date' => $data['planting_date'],
                'planting_end_date' => $data['planting_end_date'] ?? null,
                'status' => $status,
                'notes' => $data['notes'] ?? null,
            ]);

            if (!empty($data['inputs'])) {
                $cycle->inputs()->createMany($data['inputs']);
            }

            if (!empty($data['harvest_schedules'])) {
                $cycle->harvestSchedules()->createMany(
                    $data['harvest_schedules']
                );
            }

            return $cycle;
        });

        if ($request->wantsJson()) {
            return response()->json(
                $cycle->load(['inputs', 'harvestSchedules']),
                201
            );
        }

        return redirect()
            ->route('farms.show', [
                'id' => $farm->id,
                'cycle' => $cycle->id,
            ])
            ->with('status', 'Siklus tanam berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW CYCLE
    |--------------------------------------------------------------------------
    */

    public function show(Request $request, int $id)
    {
        $cycle = $this->ownedCycles($request)
            ->with([
                'farm:id,name',
                'inputs',
                'harvestSchedules',
                'activities',
                'harvests',
            ])
            ->withSum('expenses', 'amount')
            ->findOrFail($id);

        if ($request->wantsJson() || $request->boolean('json')) {
            return response()->json($cycle);
        }

        return view('farms.show', [
            'farmId' => $cycle->farm_id,
            'cycle' => $cycle,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE CYCLE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, int $id)
    {
        $cycle = $this->ownedCycles($request)->findOrFail($id);

        $data = $request->validate([
            'crop_name' => ['required', 'string', 'max:120'],
            'crop_variety' => ['nullable', 'string', 'max:120'],
            'planting_date' => ['required', 'date'],
            'planting_end_date' => [
                'nullable',
                'date',
                'after_or_equal:planting_date',
            ],
            'actual_end_date' => [
                'nullable',
                'date',
                'after_or_equal:planting_date',
            ],
            'status' => ['required', Rule::in(self::STATUSES)],
            'notes' => ['nullable', 'string'],
        ]);

        $cycle->update($data);

        return $request->wantsJson()
            ? response()->json($cycle->fresh())
            : redirect('/backend/farms/' . $cycle->farm_id)
                ->with('status', 'Siklus tanam diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE CYCLE
    |--------------------------------------------------------------------------
    */

    public function destroy(Request $request, int $id)
    {
        $farmId = DB::transaction(function () use ($request, $id) {

            $cycle = $this->ownedCycles($request)
                ->lockForUpdate()
                ->findOrFail($id);

            // Preserve cycles that already contain historical transactions.
            if (
                $cycle->expenses()->exists()
                || $cycle->harvests()->exists()
                || $cycle->activities()->exists()
            ) {
                throw ValidationException::withMessages([
                    'cycle' => 'Siklus yang sudah memiliki pengeluaran, aktivitas, atau panen tidak bisa dihapus. Ubah statusnya menjadi cancelled.',
                ]);
            }

            $cycle->inputs()->delete();
            $cycle->harvestSchedules()->delete();
            $cycle->delete();

            return $cycle->farm_id;
        });

        return $request->wantsJson()
            ? response()->noContent()
            : redirect('/backend/farms/' . $farmId)
                ->with('status', 'Siklus tanam dihapus.');
    }
}
