@extends('layouts.login&register')

@section('title', 'Login | KONAN BPS')

@section('content')

<style>

/* ======================
   CARD RESPONSIVE
====================== */

.login-card{
    width:100%;
    max-width:420px;
    margin:auto;
    padding:35px 28px;
    border-radius:18px;
    background-color: #ffffff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.login-card form input[type="email"],
.login-card form input[type="password"],
.login-card form input[type="text"] {
    width:100%;
    box-sizing:border-box;
    padding: 10px 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    margin-bottom: 15px;
    margin-top: 5px;
    outline: none;
    transition: border-color 0.3s ease;
}

.login-card form input[type="email"]:focus,
.login-card form input[type="password"]:focus,
.login-card form input[type="text"]:focus {
    border-color: #ff8c00; /* Oranye BPS */
}

.btn-login{
    width:100%;
    padding: 12px;
    background-color: #ff8c00;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.btn-login:hover {
    background-color: #e67e00;
}

.subtitle{
    text-align:center;
    margin-bottom:20px;
    color: #6c757d;
    font-size: 0.95rem;
}

.input-label {
    font-size: 0.9rem;
    font-weight: 500;
    color: #333;
}

/* ======================
   PASSWORD ROW & LINKS
====================== */

.password-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

/* Warna Oranye untuk Forgot Password */
.forgot-link{
    font-size:0.85rem;
    color: #ff8c00; /* Diubah jadi Oranye */
    text-decoration:none;
    transition: color 0.2s ease, text-decoration 0.2s ease;
}

.forgot-link:hover{
    color: #e67e00; /* Oranye lebih gelap saat di-hover */
    text-decoration:underline;
}

/* Warna Oranye untuk Sign Up */
.signup-link {
    color: #ff8c00; /* Diubah jadi Oranye */
    text-decoration: none;
    font-weight: 600;
    transition: color 0.2s ease, text-decoration 0.2s ease;
}

.signup-link:hover {
    color: #e67e00; /* Oranye lebih gelap saat di-hover */
    text-decoration: underline;
}

/* ======================
   PASSWORD ICON
====================== */

.toggle-password-img{
    position:absolute;
    right:15px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    width:20px;
    height:20px;
    opacity:0.7;
    display:none;
    margin-top: -5px;
}

/* ======================
   REMEMBER ME
====================== */

.remember-wrapper{
    display:flex;
    align-items:center;
    justify-content: flex-start;
    gap:8px;
    margin: 5px 0 20px 0;
}

.remember-wrapper input[type="checkbox"] {
    width: auto;
    margin: 0;
    cursor: pointer;
}

.remember-wrapper label {
    cursor: pointer;
    font-size: 0.9rem;
    margin: 0;
    color: #444;
}

</style>

<div class="login-card">

    <div style="text-align:center;">
        <img src="{{ asset('images/logo-bps.png') }}" style="width:50px;margin-bottom:15px;">
    </div>

    <h1 style="text-align:center; font-size: 1.5rem; margin-bottom: 5px; color: #222;">Log in to your account</h1>
    <p class="subtitle">Enter your email and password below to log in</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label class="input-label">Email address</label>
        <input type="email"
               name="email"
               placeholder="email@example.com"
               value="{{ old('email') }}"
               required autofocus>

        <div class="password-row">
            <label class="input-label">Password</label>

            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="forgot-link">
                    Forgot your password?
                </a>
            @endif
        </div>

        <div style="position:relative;">
            <input type="password"
                   name="password"
                   id="passwordInput"
                   placeholder="Password"
                   required
                   oninput="handlePasswordInput()">

            <img src="{{ asset('images/eye-off.png') }}"
                 id="eyeIcon"
                 class="toggle-password-img"
                 onclick="togglePasswordImage()">
        </div>

        <div class="remember-wrapper">
            <input type="checkbox"
                   name="remember"
                   id="remember"
                   {{ old('remember') ? 'checked' : '' }}>
            <label for="remember">Remember me</label>
        </div>

        <button type="submit" class="btn-login">Log in</button>
    </form>

    <div style="text-align:center;margin-top:20px; font-size: 0.95rem; color: #555;">
        Don’t have an account?
        <a href="{{ route('register') }}" class="signup-link">Sign up</a>
    </div>

</div>

<script>

const passwordInput = document.getElementById('passwordInput');
const eyeIcon = document.getElementById('eyeIcon');

const iconEyeOpen = "{{ asset('images/eye.png') }}";
const iconEyeClosed = "{{ asset('images/eye-off.png') }}";

function handlePasswordInput(){
    if(passwordInput.value.length>0){
        eyeIcon.style.display="block";
    }else{
        eyeIcon.style.display="none";
        passwordInput.type="password";
        eyeIcon.src=iconEyeClosed;
    }
}

function togglePasswordImage(){
    if(passwordInput.type==='password'){
        passwordInput.type='text';
        eyeIcon.src=iconEyeOpen;
    }else{
        passwordInput.type='password';
        eyeIcon.src=iconEyeClosed;
    }
}

</script>

@endsection