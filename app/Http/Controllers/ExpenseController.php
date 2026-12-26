<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExpenseController extends Controller
{
    private array $rules = [
        'title'        => 'required|max:100',
        'amount'       => 'required|numeric|min:0.01',
        'category'     => 'required|in:Food,Travel,Shopping,Bills,Health,Other',
        'expense_date' => 'required|date',
        'receipt'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ];

    private function checkOwner(Expense $expense): void
    {
        abort_if($expense->user_id !== auth()->id(), 403);
    }

    public function index()
    {
        $expenses  = auth()->user()->expenses()->latest('expense_date')->get();
        $total     = $expenses->sum('amount');
        $thisMonth = $expenses->filter(fn ($e) => $e->expense_date->isCurrentMonth())->sum('amount');

        return view('expenses.index', compact('expenses', 'total', 'thisMonth'));
    }

    public function create()
    {
        return view('expenses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules);

        if ($request->hasFile('receipt')) {
            $data['receipt'] = $request->file('receipt')->store('receipts', 'public');
        }

        auth()->user()->expenses()->create($data);
        return redirect()->route('expenses.index')->with('success', 'Expense added successfully!');
    }

    public function edit(Expense $expense)
    {
        $this->checkOwner($expense);
        return view('expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense)
    {
        $this->checkOwner($expense);
        $data = $request->validate($this->rules);

        if ($request->hasFile('receipt')) {
            if ($expense->receipt) {
                Storage::disk('public')->delete($expense->receipt);
            }
            $data['receipt'] = $request->file('receipt')->store('receipts', 'public');
        }

        $expense->update($data);
        return redirect()->route('expenses.index')->with('success', 'Expense updated successfully!');
    }

    public function destroy(Expense $expense)
    {
        $this->checkOwner($expense);

        if ($expense->receipt) {
            Storage::disk('public')->delete($expense->receipt);
        }

        $expense->delete();
        return redirect()->route('expenses.index')->with('success', 'Expense deleted successfully!');
    }
}