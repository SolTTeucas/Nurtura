<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreActivityRequest;
use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    // Hanya aktivitas milik user yang login (siklus -> lahan -> user)
    private function ownedActivities(Request $request)
    {
        return Activity::whereHas('plantingCycle.farm', fn ($q) => $q->where('user_id', $request->user()->id));
    }

    public function index(Request $request)
    {
        $request->validate([
            'planting_cycle_id' => ['nullable', 'integer'],
            'phase_key' => ['nullable', 'string', 'max:50'],
        ]);

        $activities = $this->ownedActivities($request)
            ->with(['plantingCycle:id,farm_id,crop_name,crop_variety', 'plantingCycle.farm:id,name'])
            ->when($request->planting_cycle_id, fn ($q, $v) => $q->where('planting_cycle_id', $v))
            ->when($request->phase_key, fn ($q, $v) => $q->where('phase_key', $v))
            ->orderByDesc('activity_date')
            ->paginate(20)
            ->withQueryString();

        if ($request->wantsJson() || $request->boolean('json')) {
            return response()->json($activities);
        }

        return view('farms.show', ['activities' => $activities]);
    }

    public function store(StoreActivityRequest $request)
    {
        $data = $request->validated();

        $owned = $request->user()->farms()
            ->whereHas('plantingCycles', fn ($q) => $q->where('id', $data['planting_cycle_id']))
            ->exists();
        abort_unless($owned, 403, 'Siklus tanam bukan milik Anda.');

        $activity = Activity::create($data);

        if ($request->wantsJson()) {
            return response()->json($activity, 201);
        }

        return redirect('/backend/activities')->with('status', 'Aktivitas disimpan.');
    }

    public function update(Request $request, int $id)
    {
        $activity = $this->ownedActivities($request)->findOrFail($id);

        $data = $request->validate([
            'phase_key' => ['nullable', 'string', 'max:50'],
            'activity_type' => ['required', 'string', 'max:80'],
            'activity_date' => ['required', 'date'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'quantity' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'unit' => ['nullable', 'string', 'max:30'],
        ]);

        $activity->update($data);

        return $request->wantsJson()
            ? response()->json($activity->fresh())
            : redirect('/backend/activities')->with('status', 'Aktivitas diperbarui.');
    }

    public function destroy(Request $request, int $id)
    {
        $this->ownedActivities($request)->findOrFail($id)->delete();

        return $request->wantsJson()
            ? response()->noContent()
            : redirect('/backend/activities')->with('status', 'Aktivitas dihapus.');
    }
}