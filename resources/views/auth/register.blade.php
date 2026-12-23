@extends('layouts.app')

@section('content')
<div class="auth-box">
    <h1>Create Account</h1>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label>Name</label>
        <input name="name" value="{{ old('name') }}">
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label>Password</label>
        <input type="password" name="password">
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation">

        <br><br>
        <button class="btn-primary" style="width:100%">Register</button>
    </form>
    <p>Already have an account? <a class="link" href="{{ route('login') }}">Login</a></p>
</div>
@endsection