@extends('layouts.app')

@section('content')
<h1>Edit Expense</h1>
<form method="POST" action="{{ route('expenses.update', $expense) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('expenses._form')
</form>
@endsection