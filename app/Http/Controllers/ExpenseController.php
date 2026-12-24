<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseRequest;
use App\Models\ActivityLog;
use App\Models\Expense;
use App\Models\PlantingCycle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
{
    private function categories(): array
    {
        return StoreExpenseRequest::CATEGORIES;
    }

    /**
     * Only return expenses belonging to the authenticated user.
     */
    private function ownedExpenses(Request $request)
    {
        return Expense::whereHas(
            'plantingCycle.farm',
            fn ($q) => $q->where('user_id', $request->user()->id)
        );
    }

    /**
     * Return planting cycles belonging to the authenticated user.
     */
    private function ownedPlantingCycles(Request $request)
    {
        return PlantingCycle::whereHas(
            'farm',
            fn ($q) => $q->where('user_id', $request->user()->id)
        )
            ->with('farm:id,name')
            ->orderByDesc('planting_date')
            ->get();
    }

    /**
     * Store an audit record for an expense operation.
     */
    private function logExpense(
        Request $request,
        Expense $expense,
        string $action,
        ?array $oldValues,
        ?array $newValues
    ): void {
        ActivityLog::create([
            'user_id' => $request->user()->id,
            'subject_type' => Expense::class,
            'subject_id' => $expense->id,
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'description' => match ($action) {
                'created' => 'Menambahkan pengeluaran: ' . $expense->description,
                'updated' => 'Mengubah pengeluaran: ' . $expense->description,
                'deleted' => 'Menghapus pengeluaran: ' . $expense->description,
                default => 'Melakukan perubahan pada pengeluaran.',
            },
        ]);
    }

    /**
     * Fields included in audit snapshots.
     * Receipt paths are intentionally excluded.
     */
    private function expenseSnapshot(Expense $expense): array
    {
        return [
            'planting_cycle_id' => $expense->planting_cycle_id,
            'category' => $expense->category,
            'expense_date' => $expense->expense_date?->format('Y-m-d'),
            'description' => $expense->description,
            'quantity' => $expense->quantity,
            'unit' => $expense->unit,
            'unit_price' => $expense->unit_price,
            'amount' => $expense->amount,
            'currency' => $expense->currency,
            'notes' => $expense->notes,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | EXPENSE LIST
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $request->validate([
            'category' => [
                'nullable',
                Rule::in($this->categories()),
            ],
            'farm_id' => ['nullable', 'integer'],
            'month' => [
                'nullable',
                'date_format:Y-m',
            ],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $baseQuery = $this->ownedExpenses($request);

        $query = clone $baseQuery;

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('farm_id')) {
            $query->whereHas(
                'plantingCycle.farm',
                fn ($q) => $q->where('id', $request->farm_id)
            );
        }

        if ($request->filled('month')) {
            [$year, $month] = explode('-', $request->month);

            $query->whereYear('expense_date', $year)
                ->whereMonth('expense_date', $month);
        }

        if ($request->filled('search')) {
            $keyword = $request->search;

            $query->where(function ($q) use ($keyword) {
                $q->where('description', 'like', "%{$keyword}%")
                    ->orWhere('category', 'like', "%{$keyword}%")
                    ->orWhere('notes', 'like', "%{$keyword}%")
                    ->orWhereHas(
                        'plantingCycle',
                        fn ($cycle) => $cycle
                            ->where('crop_name', 'like', "%{$keyword}%")
                            ->orWhere('crop_variety', 'like', "%{$keyword}%")
                            ->orWhereHas(
                                'farm',
                                fn ($farm) => $farm
                                    ->where('name', 'like', "%{$keyword}%")
                                    ->orWhere('location', 'like', "%{$keyword}%")
                            )
                    );
            });
        }

        $query->with([
            'plantingCycle.farm:id,name,location',
        ])->orderByDesc('expense_date')
            ->orderByDesc('id');

        // Statistics.
        $totalAmount = (clone $baseQuery)->sum('amount');

        $farmCount = $request->user()->farms()->count();

        $averagePerFarm = $farmCount > 0
            ? $totalAmount / $farmCount
            : 0;

        $largestExpense = (clone $baseQuery)
            ->with('plantingCycle.farm:id,name')
            ->orderByDesc('amount')
            ->first();

        $thisMonthAmount = (clone $baseQuery)
            ->whereYear('expense_date', now()->year)
            ->whereMonth('expense_date', now()->month)
            ->sum('amount');

        $stats = [
            'total_amount' => (float) $totalAmount,
            'average_per_farm' => (float) $averagePerFarm,
            'farm_count' => $farmCount,
            'this_month_amount' => (float) $thisMonthAmount,
            'largest_expense' => $largestExpense,
        ];

        $expenses = $query->paginate(20)->withQueryString();

        $farms = $request->user()->farms()
            ->orderBy('name')
            ->get(['id', 'name', 'location']);

        $categories = $this->categories();

        // Only show expense audit records belonging to this user.
        $history = ActivityLog::where('user_id', $request->user()->id)
            ->where('subject_type', Expense::class)
            ->with('user:id,name')
            ->latest()
            ->paginate(10, ['*'], 'history_page');

        if ($request->wantsJson() || $request->boolean('json')) {
            return response()->json([
                'stats' => $stats,
                'total_amount' => $totalAmount,
                'expenses' => $expenses,
                'history' => $history,
            ]);
        }

        return view('expenses.index', compact(
            'expenses',
            'stats',
            'farms',
            'categories',
            'history'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE EXPENSE FORM
    |--------------------------------------------------------------------------
    */

    public function create(Request $request)
    {
        $plantingCycles = $this->ownedPlantingCycles($request);
        $categories = $this->categories();

        return view('expenses.create', compact(
            'plantingCycles',
            'categories'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT EXPENSE FORM
    |--------------------------------------------------------------------------
    */

    public function edit(Request $request, int $id)
    {
        $expense = $this->ownedExpenses($request)
            ->with('plantingCycle.farm:id,name')
            ->findOrFail($id);

        $plantingCycles = $this->ownedPlantingCycles($request);
        $categories = $this->categories();

        $expenseId = $expense->id;

        return view('expenses.create', compact(
            'expense',
            'expenseId',
            'plantingCycles',
            'categories'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE EXPENSES
    |--------------------------------------------------------------------------
    */

    public function store(StoreExpenseRequest $request)
    {
        $data = $request->validated();

        $owned = $request->user()->farms()
            ->whereHas(
                'plantingCycles',
                fn ($q) => $q->where('id', $data['planting_cycle_id'])
            )
            ->exists();

        abort_unless($owned, 403, 'Siklus tanam bukan milik Anda.');

        $created = DB::transaction(function () use ($request, $data) {
            $rows = [];

            foreach ($data['expenses'] as $i => $row) {
                $receiptPath = $request->hasFile("expenses.$i.receipt")
                    ? $request->file("expenses.$i.receipt")
                        ->store('receipts', 'public')
                    : null;

                $expense = Expense::create([
                    'planting_cycle_id' => $data['planting_cycle_id'],
                    'category' => $row['category'],
                    'expense_date' => $row['expense_date'],
                    'description' => $row['description'],
                    'quantity' => $row['quantity'],
                    'unit' => $row['unit'],
                    'unit_price' => $row['unit_price'],
                    'receipt_path' => $receiptPath,
                    'notes' => $row['notes'] ?? null,
                ]);

                $this->logExpense(
                    $request,
                    $expense,
                    'created',
                    null,
                    $this->expenseSnapshot($expense)
                );

                $rows[] = $expense;
            }

            return $rows;
        });

        if ($request->wantsJson()) {
            return response()->json($created, 201);
        }

        return redirect('/expenses')
            ->with('status', count($created) . ' pengeluaran disimpan.');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE EXPENSE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, int $id)
    {
        $expense = $this->ownedExpenses($request)->findOrFail($id);

        $data = $request->validate([
            'category' => [
                'required',
                Rule::in($this->categories()),
            ],
            'expense_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'unit' => ['required', 'string', 'max:20'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'receipt' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048',
            ],
        ]);

        $oldValues = $this->expenseSnapshot($expense);
        $oldReceiptPath = $expense->receipt_path;

        DB::transaction(function () use (
            $request,
            $expense,
            $data,
            $oldValues
        ) {
            $updateData = $data;

            if ($request->hasFile('receipt')) {
                $updateData['receipt_path'] = $request->file('receipt')
                    ->store('receipts', 'public');
            }

            unset($updateData['receipt']);

            $expense->update($updateData);
            $expense->refresh();

            $this->logExpense(
                $request,
                $expense,
                'updated',
                $oldValues,
                $this->expenseSnapshot($expense)
            );
        });

        if ($request->hasFile('receipt') && $oldReceiptPath) {
            Storage::disk('public')->delete($oldReceiptPath);
        }

        if ($request->wantsJson()) {
            return response()->json($expense->fresh());
        }

        return redirect('/expenses')
            ->with('status', 'Pengeluaran diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE EXPENSE
    |--------------------------------------------------------------------------
    */

    public function destroy(Request $request, int $id)
    {
        $expense = $this->ownedExpenses($request)->findOrFail($id);

        $oldValues = $this->expenseSnapshot($expense);
        $receiptPath = $expense->receipt_path;

        DB::transaction(function () use (
            $request,
            $expense,
            $oldValues
        ) {
            $this->logExpense(
                $request,
                $expense,
                'deleted',
                $oldValues,
                null
            );

            $expense->delete();
        });

        if ($receiptPath) {
            Storage::disk('public')->delete($receiptPath);
        }

        if ($request->wantsJson()) {
            return response()->noContent();
        }

        return redirect('/expenses')
            ->with('status', 'Pengeluaran dihapus.');
    }
}