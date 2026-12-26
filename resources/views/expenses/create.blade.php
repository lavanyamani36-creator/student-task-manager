@extends('layouts.app')

@section('content')
<h1>Add Expense</h1>
<form method="POST" action="{{ route('expenses.store') }}" enctype="multipart/form-data">
    @csrf
    @include('expenses._form')
</form>
@endsection