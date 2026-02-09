@extends('layouts.login&register')

@section('title', 'Login | KONAN BPS')

@section('content')

<style>
    .password-input-wrapper {
        position: relative;
    }

    .password-input-wrapper input {
        padding-right: 52px;
    }

    .toggle-password {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        width: 34px;
        height: 34px;
        display: none;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border-radius: 50%;
        background-color: transparent;
        transition: background-color 0.2s ease, transform 0.15s ease;
    }

    /* ✨ HOVER SOFT TANPA STROKE */
    .toggle-password:hover {
        background-color: rgba(148, 163, 184, 0.15); /* abu-abu halus */
    }

    .toggle-password:active {
        transform: translateY(-50%) scale(0.95);
        background-color: rgba(148, 163, 184, 0.25);
    }

    .toggle-password img {
        width: 20px;
        height: 20px;
        object-fit: contain;
        pointer-events: none;
        opacity: 0.85;
    }
</style>

<div class="login-card">

    <div class="logo-bps">
        <img src="{{ asset('images/logo-bps.png') }}" alt="Logo BPS">
    </div>

    <h1>Log in to your account</h1>
    <p class="subtitle">Enter your email and password below to log in</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label>Email address</label>
        <input type="email" name="email"
               placeholder="email@example.com"
               value="{{ old('email') }}" required autofocus>

        <div class="password-row">
            <label>Password</label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="forgot">
                    Forgot your password?
                </a>
            @endif
        </div>

        <div class="password-input-wrapper">
            <input type="password"
                   name="password"
                   id="passwordInput"
                   placeholder="Password"
                   required>

            <span class="toggle-password"
                  id="togglePassword"
                  onclick="togglePasswordVisibility()">
                <img id="eyeIcon"
                     src="{{ asset('images/eye-off.png') }}"
                     alt="Toggle Password">
            </span>
        </div>

        <button type="submit" class="btn-login">Log in</button>
    </form>

    <div class="signup">
        Don’t have an account?
        <a href="{{ route('register') }}">Sign up</a>
    </div>

</div>

<script>
const passwordInput = document.getElementById('passwordInput');
const togglePassword = document.getElementById('togglePassword');
const eyeIcon = document.getElementById('eyeIcon');

// Ikon muncul saat mengetik
passwordInput.addEventListener('input', function () {
    if (this.value.length > 0) {
        togglePassword.style.display = 'flex';
    } else {
        togglePassword.style.display = 'none';
        this.type = 'password';
        eyeIcon.src = "{{ asset('images/eye-off.png') }}";
    }
});

function togglePasswordVisibility() {
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.src = "{{ asset('images/eye.png') }}";
    } else {
        passwordInput.type = 'password';
        eyeIcon.src = "{{ asset('images/eye-off.png') }}";
    }
}
</script>

@endsection
