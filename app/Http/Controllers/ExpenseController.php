<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseRequest;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
{
    // Semua query dibatasi ke milik user yang login lewat siklus -> lahan
    private function ownedExpenses(Request $request)
    {
        return Expense::whereHas('plantingCycle.farm', fn ($q) => $q->where('user_id', $request->user()->id));
    }

    public function index(Request $request)
    {
        $request->validate([
            'category' => ['nullable', Rule::in(StoreExpenseRequest::CATEGORIES)],
            'planting_cycle_id' => ['nullable', 'integer'],
        ]);

        $query = $this->ownedExpenses($request)
            ->with('plantingCycle.farm:id,name')
            ->when($request->category, fn ($q, $v) => $q->where('category', $v))
            ->when($request->planting_cycle_id, fn ($q, $v) => $q->where('planting_cycle_id', $v));

        $total = (clone $query)->sum('amount');
        $expenses = $query->orderByDesc('expense_date')->paginate(20)->withQueryString();

        if ($request->wantsJson() || $request->boolean('json')) {
            return response()->json(['total_amount' => $total, 'expenses' => $expenses]);
        }

        return view('expenses.index', compact('expenses', 'total'));
    }

    public function store(StoreExpenseRequest $request)
    {
        $data = $request->validated();

        // siklus harus milik user yang login
        $owned = $request->user()->farms()
            ->whereHas('plantingCycles', fn ($q) => $q->where('id', $data['planting_cycle_id']))
            ->exists();
        abort_unless($owned, 403, 'Siklus tanam bukan milik Anda.');

        $created = DB::transaction(function () use ($request, $data) {
            $rows = [];
            foreach ($data['expenses'] as $i => $row) {
                $receiptPath = $request->hasFile("expenses.$i.receipt")
                    ? $request->file("expenses.$i.receipt")->store('receipts', 'public')
                    : null;

                $rows[] = Expense::create([
                    'planting_cycle_id' => $data['planting_cycle_id'],
                    'category' => $row['category'],
                    'expense_date' => $row['expense_date'],
                    'description' => $row['description'],
                    'quantity' => $row['quantity'],
                    'unit' => $row['unit'],
                    'unit_price' => $row['unit_price'],
                    'receipt_path' => $receiptPath,
                    'notes' => $row['notes'] ?? null,
                ]); // amount dihitung di model Expense (saving)
            }
            return $rows;
        });

        if ($request->wantsJson()) {
            return response()->json($created, 201);
        }

        return redirect('/backend/expenses')->with('status', count($created).' pengeluaran disimpan.');
    }

    public function update(Request $request, int $id)
    {
        $expense = $this->ownedExpenses($request)->findOrFail($id);

        $data = $request->validate([
            'category' => ['required', Rule::in(StoreExpenseRequest::CATEGORIES)],
            'expense_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'unit' => ['required', 'string', 'max:20'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        if ($request->hasFile('receipt')) {
            if ($expense->receipt_path) {
                Storage::disk('public')->delete($expense->receipt_path);
            }
            $data['receipt_path'] = $request->file('receipt')->store('receipts', 'public');
        }
        unset($data['receipt']);

        $expense->update($data); // amount dihitung ulang di model

        return $request->wantsJson()
            ? response()->json($expense->fresh())
            : redirect('/backend/expenses')->with('status', 'Pengeluaran diperbarui.');
    }

    public function destroy(Request $request, int $id)
    {
        $expense = $this->ownedExpenses($request)->findOrFail($id);

        if ($expense->receipt_path) {
            Storage::disk('public')->delete($expense->receipt_path);
        }
        $expense->delete();

        return $request->wantsJson()
            ? response()->noContent()
            : redirect('/backend/expenses')->with('status', 'Pengeluaran dihapus.');
    }
}