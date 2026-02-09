<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang | KONAN BPS</title>
    <meta name="description" content="Sistem Pembuatan Surat Kontrak dan Pesanan BPS Kota Sukabumi">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;800&display=swap" rel="stylesheet">

    <style>
        /* RESET & BASE */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            background-color: #f3f4f6; /* Warna background halaman */
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Inter', sans-serif; /* Font baru */
            color: #1f2937;
        }

        /* CARD UTAMA */
        .card {
            width: 100%;
            max-width: 960px; /* Sedikit lebih lebar */
            background: #ffffff;
            border-radius: 24px; /* Lebih bulat */
            overflow: hidden;
            display: flex;
            box-shadow: 
                0 20px 25px -5px rgba(0, 0, 0, 0.1), 
                0 8px 10px -6px rgba(0, 0, 0, 0.1); /* Shadow berlapis */
        }

        /* BAGIAN KIRI (TEKS) */
        .card-left {
            flex: 1.2; /* Bagian teks sedikit lebih lebar dari gambar */
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .card-left h1 {
            font-size: 2.5rem;
            font-weight: 800;
            color: #111827;
            margin-bottom: 1.2rem;
            line-height: 1.1;
            letter-spacing: -0.02em;
        }

        .card-left p {
            font-size: 1.05rem;
            color: #4b5563;
            line-height: 1.7;
            margin-bottom: 2.5rem;
        }

        /* TOMBOL LOGIN */
        .btn-login {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: #f97316; /* Orange BPS */
            color: white;
            font-weight: 600;
            padding: 14px 36px;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s ease;
            width: fit-content;
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3);
        }

        .btn-login:hover {
            background-color: #ea580c;
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(249, 115, 22, 0.4);
        }

        /* FOOTER BRANDING */
        .version {
            margin-top: auto;
            padding-top: 40px;
            display: flex;
            align-items: center;
            opacity: 0.8;
        }

        .version .brand {
            font-size: 1rem;
            font-weight: 800;
            color: #ea580c;
            letter-spacing: 0.5px;
            margin-right: 10px;
        }

        .version .badge {
            background: #f3f4f6;
            color: #6b7280;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* BAGIAN KANAN (VISUAL) */
        .card-right {
            flex: 1;
            background: linear-gradient(135deg, #fb923c, #ea580c);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Pattern Lingkaran Dekoratif */
        .card-right::before, .card-right::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
        }
        .card-right::before { width: 300px; height: 300px; top: -50px; right: -50px; }
        .card-right::after { width: 150px; height: 150px; bottom: 50px; left: 50px; }

        .card-right img {
            width: 180px;
            height: auto;
            position: relative;
            z-index: 10;
            filter: drop-shadow(0 15px 25px rgba(0,0,0,0.15));
            transition: transform 0.5s ease;
        }
        
        /* Animasi halus saat kursor masuk ke area kanan */
        .card-right:hover img {
            transform: scale(1.05) rotate(-3deg);
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .card { flex-direction: column-reverse; max-width: 500px; }
            .card-right { padding: 50px 20px; min-height: 250px; }
            .card-left { padding: 40px 30px; text-align: center; align-items: center; }
            .version { justify-content: center; width: 100%; }
        }
        
        @media (max-width: 480px) {
            h1 { font-size: 2rem; }
            .btn-login { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>

    <main class="card">

        <div class="card-left">
            <h1>Selamat Datang</h1>
            <p>
                <strong>Konan</strong> adalah sistem terpadu pembuatan surat kontrak
                dan administrasi <strong>BPS Kota Sukabumi</strong>
                yang efisien, cepat, dan terstandarisasi.
            </p>

            <a href="{{ route('login') }}" class="btn-login">
                Mulai Sekarang 
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"></path></svg>
            </a>

            <div class="version">
                <span class="brand">KONAN</span>
                <span class="badge">in development</span>
            </div>
        </div>

        <div class="card-right">
            <img src="{{ asset('img/logo-bps.png') }}" 
                 alt="Logo BPS" 
                 onerror="this.onerror=null; this.src='https://upload.wikimedia.org/wikipedia/commons/2/28/Lambang_Badan_Pusat_Statistik_%28BPS%29_Indonesia.svg';">
        </div>

    </main>

</body>
</html>