@extends('layouts.login&register')

@section('title', 'Login | KONAN BPS')

@section('content')

<style>
    /* Mengatur posisi ikon mata (gambar) */
    .toggle-password-img {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        width: 20px; /* Sesuaikan ukuran gambar */
        height: 20px;
        z-index: 10;
        opacity: 0.7;
        transition: opacity 0.2s;
    }

    .toggle-password-img:hover {
        opacity: 1;
    }
</style>

<div class="login-card">

    <div class="logo-bps">
        <img src="{{ asset('images/logo-bps.png') }}" alt="Logo BPS" style="width: 50px; margin-bottom: 15px;">
    </div>

    <h1>Log in to your account</h1>
    <p class="subtitle">Enter your email and password below to log in</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label>Email address</label>
        <input type="email" 
               name="email" 
               placeholder="email@example.com"
               value="{{ old('email') }}" 
               required autofocus
               style="@error('email') border-color: #dc2626; background-color: #fef2f2; @enderror">
        
        @error('email')
            <div style="color: #dc2626; font-size: 0.85rem; margin-top: -10px; margin-bottom: 15px; text-align: left;">
                {{ $message }}
            </div>
        @enderror

        <div class="password-row">
            <label>Password</label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="forgot">
                    Forgot your password?
                </a>
            @endif
        </div>

        <div class="password-input-wrapper" style="position: relative;">
            <input type="password" 
                   name="password" 
                   id="passwordInput"
                   placeholder="Password" 
                   required
                   style="@error('password') border-color: #dc2626; background-color: #fef2f2; @enderror padding-right: 45px;">

            <img src="{{ asset('images/eye-off.png') }}" 
                 id="eyeIcon" 
                 class="toggle-password-img"
                 alt="Show Password"
                 onclick="togglePasswordImage()">
        </div>

        @error('password')
            <div style="color: #dc2626; font-size: 0.85rem; margin-top: -10px; margin-bottom: 15px; text-align: left;">
                {{ $message }}
            </div>
        @enderror

        <button type="submit" class="btn-login">Log in</button>
    </form>

    <div class="signup">
        Don’t have an account?
        <a href="{{ route('register') }}">Sign up</a>
    </div>

</div>

<script>
    function togglePasswordImage() {
        const passwordInput = document.getElementById('passwordInput');
        const eyeIcon = document.getElementById('eyeIcon');
        
        // Path gambar (sesuaikan jika nama file Anda beda)
        const iconEyeOpen = "{{ asset('images/eye.png') }}";
        const iconEyeClosed = "{{ asset('images/eye-off.png') }}";

        if (passwordInput.type === 'password') {
            // Ubah jadi text (lihat password)
            passwordInput.type = 'text';
            eyeIcon.src = iconEyeOpen;
        } else {
            // Kembalikan jadi password (sembunyikan)
            passwordInput.type = 'password';
            eyeIcon.src = iconEyeClosed;
        }
    }
</script>

@endsection