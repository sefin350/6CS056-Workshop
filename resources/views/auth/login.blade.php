@extends('layouts.app')
@section('title', 'Login')
@section('content')
<h1>Login</h1>

<form action="{{ route('login') }}" method="POST">
    @csrf

    <div>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn">Login</button>
    <a href="{{ route('register') }}">Need an account? Register</a>
</form>
@endsection
