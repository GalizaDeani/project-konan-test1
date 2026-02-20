@extends('layouts.login&register')

@section('title', 'Create Account | KONAN')

@section('content')

<style>
    .password-input-wrapper {
        position: relative;
        margin-bottom: 18px;
    }

    .password-input-wrapper input {
        padding-right: 45px;
        margin-bottom: 0 !important;
    }

    .toggle-password {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        width: 20px;
        height: 20px;
        cursor: pointer;
        opacity: 0.7;
        transition: opacity 0.2s;
        display: none; /* default hidden */
        z-index: 10;
    }

    .toggle-password:hover {
        opacity: 1;
    }

    .error-text {
        color: #dc2626; 
        font-size: 0.85rem; 
        margin-top: 5px; 
        margin-bottom: 15px; 
        text-align: left;
        font-weight: 500;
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

        <label>Nama</label>
        <input type="text" name="name" placeholder="Nama anda"
               value="{{ old('name') }}" 
               required autofocus
               style="@error('name') border-color: #dc2626; background-color: #fef2f2; @enderror">
        
        @error('name')
            <div class="error-text">{{ $message }}</div>
        @enderror

        <label>Alamat email</label>
        <input type="email" name="email" placeholder="Contoh@gmail.com"
               value="{{ old('email') }}" 
               required
               style="@error('email') border-color: #dc2626; background-color: #fef2f2; @enderror">

        @error('email')
            <div class="error-text">{{ $message }}</div>
        @enderror

        {{-- PASSWORD --}}
        <label>Password</label>
        <div class="password-input-wrapper">
            <input type="password"
                   id="password"
                   name="password"
                   placeholder="Minimal 8 karakter"
                   required
                   style="@error('password') border-color: #dc2626; background-color: #fef2f2; @enderror">

            <img src="{{ asset('images/eye-off.png') }}"
                 id="eye1"
                 class="toggle-password">
        </div>
        
        @error('password')
            <div class="error-text">{{ $message }}</div>
        @enderror

        {{-- CONFIRM PASSWORD --}}
        <label>Konfirmasi password</label>
        <div class="password-input-wrapper">
            <input type="password"
                   id="password_confirmation"
                   name="password_confirmation"
                   placeholder="Konfirmasi Password"
                   required>

            <img src="{{ asset('images/eye-off.png') }}"
                 id="eye2"
                 class="toggle-password">
        </div>

        <button type="submit" class="btn-login" style="margin-top:25px;">
            Create account
        </button>
    </form>

    <div class="signup" style="margin-top:25px;">
        Already have an account?
        <a href="{{ route('login') }}">Log in</a>
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const iconEyeOpen = "{{ asset('images/eye.png') }}";
    const iconEyeClosed = "{{ asset('images/eye-off.png') }}";

    function setupPasswordField(inputId, eyeId) {
        const input = document.getElementById(inputId);
        const eye = document.getElementById(eyeId);

        // Saat mengetik
        input.addEventListener("input", function () {
            if (input.value.length > 0) {
                eye.style.display = "block";
            } else {
                eye.style.display = "none";
                input.type = "password";
                eye.src = iconEyeClosed;
            }
        });

        // Saat klik ikon
        eye.addEventListener("click", function () {
            if (input.type === "password") {
                input.type = "text";
                eye.src = iconEyeOpen;
            } else {
                input.type = "password";
                eye.src = iconEyeClosed;
            }
        });
    }

    setupPasswordField("password", "eye1");
    setupPasswordField("password_confirmation", "eye2");

});
</script>

@endsection
