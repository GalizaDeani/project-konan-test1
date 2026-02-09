@extends('layouts.dashboard')

@section('title', 'Dashboard Utama')

@section('content')
    <style>
        .welcome-banner {
            background: linear-gradient(90deg, #ff9f43 0%, #ff8c00 100%);
            color: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(255, 140, 0, 0.2);
            margin-bottom: 30px; 
        }
        .welcome-banner h2 { font-weight: 700; margin-bottom: 10px; font-size: 1.8rem; margin-top: 0; }
        .welcome-banner p { margin: 0; font-size: 1rem; opacity: 0.9; }
    </style>

    <div class="welcome-banner">
        <h2>Selamat Datang, {{ Auth::user()->name }}!</h2>
        <p>Sistem Pembuatan Surat Kontrak dan Pesanan - KONAN BPS Kota Sukabumi</p>
    </div>

@endsection