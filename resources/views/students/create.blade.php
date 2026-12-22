@extends('layouts.app')

@section('content')
<h1>Add Student</h1>
<form method="POST" action="{{ route('students.store') }}">
    @csrf
    @include('students._form')
</form>
@endsection
