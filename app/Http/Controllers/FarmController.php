<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFarmRequest;
use App\Http\Requests\UpdateFarmRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FarmController extends Controller
{
    public function index(Request $request)
    {
        $farms = $request->user()->farms()
            ->with([
                'plantingCycles' => fn ($q) => $q
                    ->withSum('expenses', 'amount')
                    ->latest('planting_date'),
            ])
            ->latest()
            ->get();

        $stats = [
            'total_farms' => $farms->count(),

            'total_area_ha' => round($farms->sum(
                fn ($f) => $f->land_area_unit === 'm2'
                    ? $f->land_area / 10000
                    : $f->land_area
            ), 2),

            'active_cycles' => $farms->flatMap
                ->plantingCycles
                ->where('status', 'active')
                ->count(),

            'farms_without_active_cycle' => $farms->filter(
                fn ($f) => $f->plantingCycles
                    ->where('status', 'active')
                    ->isEmpty()
            )->count(),
        ];

        if ($request->wantsJson() || $request->boolean('json')) {
            return response()->json([
                'stats' => $stats,
                'farms' => $farms,
            ]);
        }

        return view('farms.index', compact('farms', 'stats'));
    }

    public function store(StoreFarmRequest $request)
    {
        $data = $request->validated();

        // Support both the new plural format and the legacy singular format.
        $harvestSchedules = $data['harvest_schedules'] ?? [];

        if (empty($harvestSchedules) && !empty($data['harvest_schedule'])) {
            $harvestSchedules = [$data['harvest_schedule']];
        }

        $farm = DB::transaction(function () use (
            $request,
            $data,
            $harvestSchedules
        ) {

            $photoPath = $request->hasFile('photo')
                ? $request->file('photo')->store('farms', 'public')
                : null;

            // Create farm
            $farm = $request->user()->farms()->create([
                'name' => $data['name'],
                'location' => $data['location'],
                'land_area' => $data['land_area'],
                'land_area_unit' => $data['land_area_unit'],
                'soil_type' => $data['soil_type'],
                'irrigation_type' => $data['irrigation_type'],
                'photo_path' => $photoPath,
                'notes' => $data['notes'] ?? null,
            ]);

            // Create the first planting cycle
            $cycle = $farm->plantingCycles()->create([
                'crop_name' => $data['crop_name'],
                'crop_variety' => $data['crop_variety'] ?? null,
                'planting_date' => $data['planting_date'],
                'planting_end_date' => $data['planting_end_date'] ?? null,
                'status' => Carbon::parse($data['planting_date'])->isFuture()
                    ? 'planned'
                    : 'active',
            ]);

            // Create fertilizer and pesticide inputs
            if (!empty($data['inputs'])) {
                $cycle->inputs()->createMany($data['inputs']);
            }

            // Create every planned harvest schedule
            if (!empty($harvestSchedules)) {
                $cycle->harvestSchedules()->createMany($harvestSchedules);
            }

            return $farm;
        });

        if ($request->wantsJson()) {
            return response()->json(
                $farm->load('plantingCycles'),
                201
            );
        }

        return redirect()
            ->route('farms.show', $farm->id)
            ->with('status', 'Lahan berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT FARM
    |--------------------------------------------------------------------------
    */

    public function edit(Request $request, int $id)
    {
        // Only allow the authenticated user to edit their own farm.
        $farm = $request->user()->farms()->findOrFail($id);

        return view('farms.edit', compact('farm'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE FARM
    |--------------------------------------------------------------------------
    */

    public function update(UpdateFarmRequest $request, int $id)
    {
        // Find the farm through the authenticated user's relationship.
        $farm = $request->user()->farms()->findOrFail($id);

        $data = $request->validated();

        $oldPhotoPath = $farm->photo_path;
        $newPhotoPath = null;

        // Store a new photo only when the user uploads one.
        if ($request->hasFile('photo')) {
            $newPhotoPath = $request->file('photo')
                ->store('farms', 'public');

            if (!$newPhotoPath) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'photo' => 'Foto gagal diunggah. Silakan coba kembali.',
                    ]);
            }
        }

        // Update only the farm information.
        $farm->update([
            'name' => $data['name'],
            'location' => $data['location'],
            'land_area' => $data['land_area'],
            'land_area_unit' => $data['land_area_unit'],
            'soil_type' => $data['soil_type'],
            'irrigation_type' => $data['irrigation_type'],
            'notes' => $data['notes'] ?? null,
            'photo_path' => $newPhotoPath ?? $oldPhotoPath,
        ]);

        // Delete the old photo only after the new one has been saved.
        if ($newPhotoPath && $oldPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        if ($request->wantsJson()) {
            return response()->json($farm->fresh());
        }

        return redirect()
            ->route('farms.show', $farm->id)
            ->with('status', 'Informasi lahan berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW FARM
    |--------------------------------------------------------------------------
    */

    public function show(Request $request, int $id)
    {
        $farm = $request->user()->farms()
            ->with([
                'plantingCycles' => fn ($q) => $q
                    ->withSum('expenses', 'amount')
                    ->with(['inputs', 'harvestSchedules']),
            ])
            ->findOrFail($id);

        if ($request->wantsJson() || $request->boolean('json')) {
            return response()->json($farm);
        }

        return view('farms.show', [
            'farmId' => $farm->id,
            'farm' => $farm,
        ]);
    }
}
