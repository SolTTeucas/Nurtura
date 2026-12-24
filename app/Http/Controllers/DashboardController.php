<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Harvest;
use App\Models\PlantingCycle;
use App\Models\Sale;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $user = $request->user();
        $from = $request->input('from');
        $to = $request->input('to');

        // semua data dibatasi ke siklus milik user
        $cycleIds = PlantingCycle::whereHas('farm', fn ($q) => $q->where('user_id', $user->id))->pluck('id');

        $range = function ($query, string $column) use ($from, $to) {
            return $query
                ->when($from, fn ($q) => $q->whereDate($column, '>=', $from))
                ->when($to, fn ($q) => $q->whereDate($column, '<=', $to));
        };

        $expenses = $range(Expense::whereIn('planting_cycle_id', $cycleIds), 'expense_date');
        $expenseTotal = (float) (clone $expenses)->sum('amount');
        $expenseByCategory = (clone $expenses)
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->pluck('total', 'category')
            ->map(fn ($v) => (float) $v);

        $harvestByUnit = $range(Harvest::whereIn('planting_cycle_id', $cycleIds), 'harvest_date')
            ->selectRaw('unit, SUM(quantity) as total')
            ->groupBy('unit')
            ->pluck('total', 'unit')
            ->map(fn ($v) => (float) $v);

        $salesBase = fn () => $range(
            Sale::join('harvests', 'harvests.id', '=', 'sales.harvest_id')
                ->whereIn('harvests.planting_cycle_id', $cycleIds),
            'sales.sale_date'
        );

        $revenue = (float) $salesBase()->sum('sales.gross_amount');
        $soldByUnit = $salesBase()
            ->selectRaw('harvests.unit as unit, SUM(sales.quantity_sold) as total')
            ->groupBy('harvests.unit')
            ->pluck('total', 'unit')
            ->map(fn ($v) => (float) $v);

        $data = [
            'range' => ['from' => $from, 'to' => $to],
            'totals' => [
                'revenue' => round($revenue, 2),
                'expenses' => round($expenseTotal, 2),
                'profit' => round($revenue - $expenseTotal, 2),
            ],
            'expenses_by_category' => $expenseByCategory,
            'harvest_by_unit' => $harvestByUnit,
            'sold_by_unit' => $soldByUnit,
            'counts' => [
                'farms' => $user->farms()->count(),
                'active_cycles' => PlantingCycle::whereIn('id', $cycleIds)->where('status', 'active')->count(),
            ],
        ];

        if ($request->wantsJson() || $request->boolean('json')) {
            return response()->json($data);
        }

        return view('dashboard.index', ['summary' => $data]);
    }
}