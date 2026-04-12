@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/auth.css') }}">

<div class="auth-page">

    <div class="auth-box register">

        <!-- IMAGE -->
        <div class="auth-image">
            <img src="{{ asset('images/register.jpg') }}" alt="Clayara Register">
        </div>

        <!-- FORM -->
        <div class="auth-container">

            <h1 class="auth-title">Create Account</h1>
            <p class="auth-subtitle">
                Join Clayara and manage your flower journey
            </p>

            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-input" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-input" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-input" required>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-input" required>
                </div>

                <button class="btn-auth">Register</button>

                <div class="auth-footer">
                    Already have an account?
                    <a href="{{ route('login') }}">Login</a>
                </div>

            </form>

        </div>

    </div>

</div>

@endsection
