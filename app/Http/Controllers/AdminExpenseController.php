<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Http\Request;

class AdminExpenseController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(auth()->user()->is_admin, 403);

        // Expenses pannina users mattum, avanga total kooda
        $users = User::has('expenses')
            ->withCount('expenses')
            ->withSum('expenses', 'amount')
            ->get();

        $userId = $request->query('user');

        $expenses = Expense::with('user')
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->latest('expense_date')
            ->get();

        $total = $expenses->sum('amount');

        return view('admin.expenses', compact('users', 'expenses', 'total', 'userId'));
    }
}