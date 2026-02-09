@extends('layouts.login&register')

@section('title', 'Create Account | KONAN')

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
        transition: background-color 0.2s ease, transform 0.15s ease;
    }

    .toggle-password:hover {
        background-color: rgba(148, 163, 184, 0.15);
    }

    .toggle-password:active {
        transform: translateY(-50%) scale(0.95);
    }

    .toggle-password img {
        width: 20px;
        height: 20px;
        pointer-events: none;
        opacity: 0.85;
    }
</style>

<div class="login-card">

    <div class="logo-bps">
        <img src="{{ asset('images/logo-bps.png') }}"
             alt="Logo BPS"
             onerror="this.style.display='none'">
    </div>

    <h1>Create an account</h1>
    <p class="subtitle">Enter your details below to create your account</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label>Name</label>
        <input type="text" name="name" placeholder="Your name"
               value="{{ old('name') }}" required autofocus>

        <label>Email address</label>
        <input type="email" name="email" placeholder="email@example.com"
               value="{{ old('email') }}" required>

        {{-- PASSWORD --}}
        <label>Password</label>
        <div class="password-input-wrapper">
            <input type="password"
                   id="password"
                   name="password"
                   placeholder="Password"
                   required>

            <span class="toggle-password" id="togglePassword1">
                <img src="{{ asset('images/eye-off.png') }}" id="eye1">
            </span>
        </div>

        {{-- CONFIRM PASSWORD --}}
        <label>Confirm password</label>
        <div class="password-input-wrapper">
            <input type="password"
                   id="password_confirmation"
                   name="password_confirmation"
                   placeholder="Confirm password"
                   required>

            <span class="toggle-password" id="togglePassword2">
                <img src="{{ asset('images/eye-off.png') }}" id="eye2">
            </span>
        </div>

        <button type="submit" class="btn-login" style="margin-top:10px;">
            Create account
        </button>
    </form>

    <div class="signup" style="margin-top:25px;">
        Already have an account?
        <a href="{{ route('login') }}">Log in</a>
    </div>

</div>

<script>
function initPasswordToggle(inputId, toggleId, eyeId) {
    const input  = document.getElementById(inputId);
    const toggle = document.getElementById(toggleId);
    const eye    = document.getElementById(eyeId);

    let isVisible = false; // 🔥 STATE FIX

    // show / hide icon when typing
    input.addEventListener('input', () => {
        toggle.style.display = input.value.length > 0 ? 'flex' : 'none';

        if (input.value.length === 0) {
            input.type = 'password';
            eye.src = "{{ asset('images/eye-off.png') }}";
            isVisible = false;
        }
    });

    // toggle click
    toggle.addEventListener('click', () => {
        isVisible = !isVisible;

        input.type = isVisible ? 'text' : 'password';
        eye.src = isVisible
            ? "{{ asset('images/eye.png') }}"
            : "{{ asset('images/eye-off.png') }}";
    });
}

// INIT
initPasswordToggle('password', 'togglePassword1', 'eye1');
initPasswordToggle('password_confirmation', 'togglePassword2', 'eye2');
</script>

@endsection
