<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFarmRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FarmController extends Controller
{
    public function index(Request $request)
    {
        $farms = $request->user()->farms()
            ->with(['plantingCycles' => fn ($q) => $q->withSum('expenses', 'amount')->latest('planting_date')])
            ->latest()
            ->get();

        $stats = [
            'total_farms' => $farms->count(),
            'total_area_ha' => round($farms->sum(
                fn ($f) => $f->land_area_unit === 'm2' ? $f->land_area / 10000 : $f->land_area
            ), 2),
            'active_cycles' => $farms->flatMap->plantingCycles->where('status', 'active')->count(),
            'farms_without_active_cycle' => $farms->filter(
                fn ($f) => $f->plantingCycles->where('status', 'active')->isEmpty()
            )->count(),
        ];

        if ($request->wantsJson() || $request->boolean('json')) {
            return response()->json(['stats' => $stats, 'farms' => $farms]);
        }

        return view('farms.index', compact('farms', 'stats'));
    }

    public function store(StoreFarmRequest $request)
    {
        $data = $request->validated();

        $farm = DB::transaction(function () use ($request, $data) {
            $photoPath = $request->hasFile('photo')
                ? $request->file('photo')->store('farms', 'public')
                : null;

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

            $cycle = $farm->plantingCycles()->create([
                'crop_name' => $data['crop_name'],
                'crop_variety' => $data['crop_variety'] ?? null,
                'planting_date' => $data['planting_date'],
                'planting_end_date' => $data['planting_end_date'] ?? null,
                'status' => Carbon::parse($data['planting_date'])->isFuture() ? 'planned' : 'active',
            ]);

            if (! empty($data['inputs'])) {
                $cycle->inputs()->createMany($data['inputs']);
            }

            $schedule = $data['harvest_schedule'] ?? [];
            if (! empty($schedule['start_date'])) {
                $cycle->harvestSchedules()->create($schedule);
            }

            return $farm;
        });

        if ($request->wantsJson()) {
            return response()->json($farm->load('plantingCycles'), 201);
        }

        return redirect('/backend/farms/'.$farm->id)->with('status', 'Lahan berhasil ditambahkan.');
    }

    public function show(Request $request, int $id)
    {
        // hanya lahan milik user yang login; milik orang lain -> 404
        $farm = $request->user()->farms()
            ->with(['plantingCycles' => fn ($q) => $q->withSum('expenses', 'amount')->with(['inputs', 'harvestSchedules'])])
            ->findOrFail($id);

        if ($request->wantsJson() || $request->boolean('json')) {
            return response()->json($farm);
        }

        return view('farms.show', ['farmId' => $farm->id, 'farm' => $farm]);
    }
}