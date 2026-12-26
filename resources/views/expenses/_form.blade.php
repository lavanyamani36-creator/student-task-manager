<label>Title</label>
<input name="title" value="{{ old('title', $expense->title ?? '') }}" placeholder="Lunch, Bus ticket...">
@error('title') <div class="error">{{ $message }}</div> @enderror

<label>Amount (₹)</label>
<input type="number" step="0.01" name="amount" value="{{ old('amount', $expense->amount ?? '') }}">
@error('amount') <div class="error">{{ $message }}</div> @enderror

<label>Category</label>
<select name="category">
    @foreach (['Food', 'Travel', 'Shopping', 'Bills', 'Health', 'Other'] as $cat)
        <option value="{{ $cat }}" {{ old('category', $expense->category ?? '') === $cat ? 'selected' : '' }}>
            {{ $cat }}
        </option>
    @endforeach
</select>
@error('category') <div class="error">{{ $message }}</div> @enderror

<label>Date</label>
<input type="date" name="expense_date"
       value="{{ old('expense_date', isset($expense) ? $expense->expense_date->format('Y-m-d') : now()->toDateString()) }}">
@error('expense_date') <div class="error">{{ $message }}</div> @enderror

<label>Bill Image (optional)</label>
<input type="file" name="receipt" accept="image/png,image/jpeg,image/webp">
@error('receipt') <div class="error">{{ $message }}</div> @enderror

@if (!empty($expense->receipt))
    <p>Current bill:</p>
    <img class="avatar" src="{{ asset('storage/' . $expense->receipt) }}" alt="Bill">
@endif

<br><br>
<button class="btn-primary">Save</button>
<a class="btn btn-gray" href="{{ route('expenses.index') }}">Cancel</a>