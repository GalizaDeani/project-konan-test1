@extends('layouts.login&register')

@section('title', 'Create Account | KONAN')

@section('content')
    <div class="login-card">

        <div class="logo-bps">
            <img src="{{ asset('img/logo-bps.png') }}" alt="Logo BPS" onerror="this.style.display='none'">
        </div>

        <h1>Create an account</h1>
        <p class="subtitle">
            Enter your details below to create your account
        </p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <label>Name</label>
            <input type="text" name="name" placeholder="Your name" value="{{ old('name') }}" required autofocus>
            @error('name')
                <span class="text-danger">{{ $message }}</span>
            @enderror

            <label>Email address</label>
            <input type="email" name="email" placeholder="email@example.com" value="{{ old('email') }}" required>
            @error('email')
                <span class="text-danger">{{ $message }}</span>
            @enderror

            <label>Password</label>
            <input type="password" name="password" placeholder="Password" required>
            @error('password')
                <span class="text-danger">{{ $message }}</span>
            @enderror

            <label>Confirm password</label>
            <input type="password" name="password_confirmation" placeholder="Confirm password" required>
            
            <button type="submit" class="btn-login"> Create account
            </button>
        </form>

        <div class="login-link" style="margin-top: 25px;">
            Already have an account?
            <a href="{{ route('login') }}" style="color: #ff7a00; text-decoration: none; font-weight: 600;">Log in</a>
        </div>

    </div>
@endsection