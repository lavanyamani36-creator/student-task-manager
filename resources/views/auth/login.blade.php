@extends('layouts.app')

@section('content')
<div class="auth-box">
    <h1>Login</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label>Password</label>
        <input type="password" name="password">

        <label style="font-weight:400">
            <input type="checkbox" name="remember" style="width:auto"> Remember me
        </label>

        <br>
        <button class="btn-primary" style="width:100%">Login</button>
    </form>
    <p>New here? <a class="link" href="{{ route('register') }}">Create an account</a></p>
</div>
@endsection