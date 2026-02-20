@extends('layouts.login&register')

@section('title', 'Forgot Password | KONAN BPS')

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

.login-card form input[type="email"] {
    width:100%;
    box-sizing:border-box;
    padding: 10px 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    margin-bottom: 20px;
    margin-top: 5px;
    outline: none;
    transition: border-color 0.3s ease;
}

.login-card form input[type="email"]:focus {
    border-color: #ff8c00; /* Oranye BPS */
}

.btn-login{
    width:100%;
    padding: 12px;
    background-color: #ff8c00; /* Oranye BPS */
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.btn-login:hover {
    background-color: #e67e00; /* Oranye lebih gelap saat di-hover */
}

.subtitle{
    text-align:center;
    margin-bottom:25px;
    color: #6c757d;
    font-size: 0.95rem;
    line-height: 1.5;
}

.input-label {
    font-size: 0.9rem;
    font-weight: 500;
    color: #333;
}

/* ======================
   LINKS
====================== */

.back-link {
    color: #ff8c00; /* Oranye BPS */
    text-decoration: none;
    font-weight: 600;
    transition: color 0.2s ease, text-decoration 0.2s ease;
}

.back-link:hover {
    color: #e67e00;
    text-decoration: underline;
}

/* ======================
   ALERTS (SUCCESS & ERROR)
====================== */

.alert-success {
    background-color: #d4edda;
    color: #155724;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 20px;
    font-size: 0.9rem;
    text-align: center;
    border: 1px solid #c3e6cb;
}

.alert-error {
    background-color: #f8d7da;
    color: #721c24;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 20px;
    font-size: 0.9rem;
    text-align: center;
    border: 1px solid #f5c6cb;
}

</style>

<div class="login-card">

    <div style="text-align:center;">
        <img src="{{ asset('images/logo-bps.png') }}" style="width:50px;margin-bottom:15px;" alt="Logo BPS">
    </div>

    <h1 style="text-align:center; font-size: 1.5rem; margin-bottom: 5px; color: #222;">Forgot Password</h1>
    <p class="subtitle">Enter your email address and we will send you a link to reset your password.</p>

    @if (session('status'))
        <div class="alert-success">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <label class="input-label" for="email">Email address</label>
        <input type="email"
               name="email"
               id="email"
               placeholder="email@example.com"
               value="{{ old('email') }}"
               required autofocus>

        <button type="submit" class="btn-login">Send Reset Link</button>
    </form>

    <div style="text-align:center;margin-top:20px; font-size: 0.95rem; color: #555;">
        Remember your password?
        <a href="{{ route('login') }}" class="back-link">Back to login</a>
    </div>

</div>

@endsection