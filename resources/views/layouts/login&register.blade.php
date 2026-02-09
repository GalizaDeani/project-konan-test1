<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login | KONAN')</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- CSS GLOBAL --- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }

        body {
            min-height: 100vh;
            background: #f4f6f8;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden; 
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        /* --- CSS CARD & FORM --- */
        .login-card {
            background: #ffffff;
            padding: 40px 30px;
            border-radius: 18px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
            text-align: center;
        }

        .logo-bps img { width: 42px; margin-bottom: 15px; }

        h1 { font-size: 26px; color: #111827; margin-bottom: 6px; }

        .subtitle { font-size: 14px; color: #6b7280; margin-bottom: 30px; }

        label { display: block; text-align: left; font-size: 14px; margin-bottom: 6px; color: #374151; font-weight: 500; }

        /* Input Umum */
        input[type="text"], 
        input[type="email"], 
        input[type="password"] {
            width: 100%; 
            padding: 14px; 
            border-radius: 10px; 
            border: 2px solid #e5e7eb;
            outline: none; 
            font-size: 14px; 
            margin-bottom: 18px; 
            transition: border-color 0.2s;
        }

        input:focus { border-color: #ff7a00; }

        /* --- FITUR LIHAT PASSWORD (MATA) --- */
        .password-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
            margin-bottom: 18px;
        }

        /* Input password perlu padding kanan ekstra supaya teks tidak tertutup ikon */
        .password-input-wrapper input {
            margin-bottom: 0 !important;
            padding-right: 45px; 
            width: 100%;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            cursor: pointer;
            color: #9ca3af;
            z-index: 10;
            transition: color 0.2s;
        }

        .toggle-password:hover { color: #ff7a00; }

        /* --- LAIN-LAIN --- */
        .password-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;}

        .forgot { font-size: 13px; color: #ff7a00; text-decoration: none; }

        .remember { display: flex; align-items: center; gap: 8px; font-size: 14px; color: #374151; }

        .btn-login {
            width: 100%; padding: 14px; background: #ff7a00; border: none; border-radius: 12px;
            color: white; font-size: 16px; font-weight: 600; cursor: pointer; transition: background-color 0.3s;
        }

        .btn-login:hover { background: #e96c00; }

        .signup { margin-top: 25px; font-size: 14px; color: #6b7280; }
        .signup a { color: #ff7a00; text-decoration: none; font-weight: 600; }
        
        /* Alert Error */
        .text-danger { 
            color: #dc2626; 
            background-color: #fef2f2;
            border: 1px solid #fee2e2;
            padding: 10px;
            border-radius: 8px;
            font-size: 0.85rem; 
            text-align: left; 
            margin-bottom: 15px; 
            display: block; 
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 480px) {
            .login-container { padding: 15px; }
            .login-card { padding: 30px 20px; }
            h1 { font-size: 22px; }
            .password-row { flex-wrap: wrap; gap: 10px; }
        }
    </style>
</head>
<body>

    <div class="login-container">
        @yield('content')
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                // Ubah ikon jadi mata dicoret (slash)
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = "password";
                // Kembalikan ikon jadi mata biasa
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>

</body>
</html>