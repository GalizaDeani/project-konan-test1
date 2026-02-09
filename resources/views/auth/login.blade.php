@extends('layouts.login&register')

@section('title', 'Login | KONAN BPS')

@section('content')

<style>
    .password-input-wrapper {
        position: relative;
    }

    .toggle-password {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .toggle-password svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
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
        <input type="email" name="email" placeholder="email@example.com"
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
            <input type="password" name="password" id="passwordInput"
                   placeholder="Password" required>

            <span class="toggle-password" onclick="togglePasswordVisibility()">
                <!-- IKON MATA TERBUKA -->
                <svg id="eyeOpen" style="display:none"
                     xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2"
                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2"
                          d="M2.458 12C3.732 7.943 7.523 5 12 5
                             c4.478 0 8.268 2.943 9.542 7
                             -1.274 4.057-5.064 7-9.542 7
                             -4.477 0-8.268-2.943-9.542-7z"/>
                </svg>

                <!-- IKON MATA TERTUTUP (DEFAULT) -->
                <svg id="eyeClosed"
                     xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2"
                          d="M13.875 18.825A10.05 10.05 0 0112 19
                             c-4.478 0-8.268-2.943-9.543-7
                             a9.97 9.97 0 011.563-3.029
                             m5.858.908a3 3 0 114.243 4.243
                             M3 3l18 18"/>
                </svg>
            </span>
        </div>

        <button type="submit" class="btn-login">Log in</button>
    </form>

    <div class="signup">
        Don’t have an account? <a href="{{ route('register') }}">Sign up</a>
    </div>
</div>

<script>
function togglePasswordVisibility() {
    const password = document.getElementById("passwordInput");
    const eyeOpen = document.getElementById("eyeOpen");
    const eyeClosed = document.getElementById("eyeClosed");

    if (password.type === "password") {
        password.type = "text";
        eyeOpen.style.display = "block";
        eyeClosed.style.display = "none";
    } else {
        password.type = "password";
        eyeOpen.style.display = "none";
        eyeClosed.style.display = "block";
    }
}
</script>

@endsection
