<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Welcome | KONAN</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f4f6f8;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            width: 100%;
            padding: 20px;
        }

        .card {
            max-width: 1000px;
            margin: auto;
            display: flex;
            border-radius: 20px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .card-left {
            flex: 1;
            padding: 60px;
        }

        .card-left h1 {
            font-size: 36px;
            color: #1f2937;
            margin-bottom: 20px;
        }

        .card-left p {
            font-size: 16px;
            color: #4b5563;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .btn-login {
            display: inline-block;
            padding: 12px 36px;
            background: #ff7a00;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #e96c00;
        }

        .version {
            margin-top: 35px;
        }

        .version .brand {
            font-size: 22px;
            font-weight: 700;
            color: #ff7a00;
        }

        .version small {
            margin-left: 6px;
            color: #9ca3af;
        }

        .card-right {
            flex: 1;
            background: linear-gradient(135deg, #ff6a00, #ffb347);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-right img {
            width: 220px;
            opacity: 0.9;
        }

        @media (max-width: 768px) {
            .card {
                flex-direction: column;
            }

            .card-left {
                padding: 40px;
            }

            .card-right {
                padding: 40px 0;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">

        <!-- LEFT -->
        <div class="card-left">
            <h1>Selamat Datang</h1>
            <p>
                <strong>Konan</strong> adalah sistem pembuatan surat kontrak
                dan surat pesanan <strong>BPS Kota Sukabumi</strong>
                yang efisien dan terstandarisasi.
            </p>

            <!-- TOMBOL LOGIN -->
            <a href="/login" class="btn-login">Login</a>

            <div class="version">
                <span class="brand">KONAN</span>
                <small>v1.0</small>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="card-right">
            <img src="{{ asset('images/logo-bps.png') }}" alt="Logo-bps">
        </div>

    </div>
</div>

</body>
</html>
