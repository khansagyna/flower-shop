@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/auth.css') }}">

<div class="auth-container">

    <h1 class="auth-title">Welcome Back 🌸</h1>
    <p class="auth-subtitle">Please login to access your admin dashboard.</p>

    {{-- Message Error --}}
    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-input" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-input" required>
        </div>

        <button class="btn-auth">Login</button>

        <div class="auth-footer">
            Don't have an account?
            <a href="{{ route('register') }}">Register</a>
        </div>
    </form>

</div>

@endsection
