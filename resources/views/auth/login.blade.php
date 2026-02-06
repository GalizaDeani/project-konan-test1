@extends('layouts.login&register')

@section('title', 'Login | KONAN BPS')

@section('content')
    <div class="login-card">

        <div class="logo-bps">
            <img src="{{ asset('img/logo-bps.png') }}" alt="Logo BPS" onerror="this.style.display='none'">
        </div>

        <h1>Log in to your account</h1>
        <p class="subtitle">
            Enter your email and password below to log in
        </p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <label>Email address</label>
            <input type="email" name="email" placeholder="email@example.com" value="{{ old('email') }}" required autofocus>
            @error('email')
                <span class="text-danger">{{ $message }}</span>
            @enderror

            <div class="password-row">
                <label>Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot">Forgot your password?</a>
                @endif
            </div>
            <input type="password" name="password" placeholder="Password" required>
            @error('password')
                <span class="text-danger">{{ $message }}</span>
            @enderror

            <div class="remember">
                <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <label for="remember" style="margin:0; cursor:pointer;">Remember me</label>
            </div>

            <button type="submit" class="btn-login">Log in</button>
        </form>

        <div class="signup">
            Don’t have an account?
            <a href="{{ route('register') }}">Sign up</a>
        </div>

    </div>
@endsection