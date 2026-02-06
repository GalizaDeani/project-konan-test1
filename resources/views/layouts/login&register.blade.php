<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login | KONAN')</title> 

    <style>
        /* --- CSS GLOBAL --- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }

        body {
            min-height: 100vh;
            background: #f4f6f8;
            display: flex;
            align-items: center;
            justify-content: center;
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
            transition: 0.2s;
        }

        input:focus { border-color: #ff7a00; }

        .password-row { display: flex; justify-content: space-between; align-items: center; }

        .forgot { font-size: 13px; color: #ff7a00; text-decoration: none; }

        .remember { display: flex; align-items: center; gap: 8px; font-size: 14px; color: #374151; margin: 15px 0 25px; }

        .btn-login {
            width: 100%; padding: 14px; background: #ff7a00; border: none; border-radius: 12px;
            color: white; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s;
        }

        .btn-login:hover { background: #e96c00; }

        .signup { margin-top: 25px; font-size: 14px; color: #6b7280; }
        .signup a { color: #ff7a00; text-decoration: none; font-weight: 600; }
        
        /* Error Message Style */
        .text-danger { color: #dc2626; font-size: 0.85rem; text-align: left; margin-top: -15px; margin-bottom: 15px; display: block; }
    </style>
</head>
<body>

    <div class="login-container">
        @yield('content')
    </div>

</body>
</html>