@extends('layouts.app')

@section('content')
<div class="top">
    <h1>💰 My Expenses</h1>
    <a class="btn btn-primary" href="{{ route('expenses.create') }}">+ Add Expense</a>
</div>

<div class="summary">
    <div class="stat"><small>Total Spent</small><strong>₹{{ number_format($total, 2) }}</strong></div>
    <div class="stat"><small>This Month</small><strong>₹{{ number_format($thisMonth, 2) }}</strong></div>
    <div class="stat"><small>Entries</small><strong>{{ $expenses->count() }}</strong></div>
</div>

<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Bill</th>
            <th>Title</th>
            <th>Category</th>
            <th>Amount</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($expenses as $expense)
        <tr>
            <td>{{ $expense->expense_date->format('d M Y') }}</td>
            <td>
                @if ($expense->receipt)
                    <a href="{{ asset('storage/' . $expense->receipt) }}" target="_blank">
                        <img class="avatar" src="{{ asset('storage/' . $expense->receipt) }}" alt="Bill">
                    </a>
                @else
                    <div class="avatar avatar-empty">–</div>
                @endif
            </td>
            <td>{{ $expense->title }}</td>
            <td><span class="year">{{ $expense->category }}</span></td>
            <td>₹{{ number_format($expense->amount, 2) }}</td>
            <td>
                <div class="actions">
                    <a class="btn btn-edit" href="{{ route('expenses.edit', $expense) }}">Edit</a>
                    <form method="POST" action="{{ route('expenses.destroy', $expense) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn-delete">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="empty">No expenses yet. Click "Add Expense" to start!</td></tr>
    @endforelse
    </tbody>
</table>
@endsection