@extends('layouts.app')

@section('content')
<div class="top">
    <h1>🛡️ All Users' Expenses</h1>
</div>

<div class="summary">
    <div class="stat"><small>Users with expenses</small><strong>{{ $users->count() }}</strong></div>
    <div class="stat"><small>Entries shown</small><strong>{{ $expenses->count() }}</strong></div>
    <div class="stat"><small>Total shown</small><strong>₹{{ number_format($total, 2) }}</strong></div>
</div>

<form method="GET" action="{{ route('admin.expenses') }}">
    <label>Filter by user</label>
    <select name="user" onchange="this.form.submit()">
        <option value="">All users</option>
        @foreach ($users as $u)
            <option value="{{ $u->id }}" {{ (string) $userId === (string) $u->id ? 'selected' : '' }}>
                {{ $u->name }} ({{ $u->expenses_count }} entries · ₹{{ number_format($u->expenses_sum_amount, 2) }})
            </option>
        @endforeach
    </select>
</form>

<br>

<table>
    <thead>
        <tr>
            <th>User</th>
            <th>Date</th>
            <th>Bill</th>
            <th>Title</th>
            <th>Category</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($expenses as $expense)
        <tr>
            <td>{{ $expense->user->name }}</td>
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
        </tr>
    @empty
        <tr><td colspan="6" class="empty">No expenses found.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection