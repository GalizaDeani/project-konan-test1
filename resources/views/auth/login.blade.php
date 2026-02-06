<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | KONAN</title>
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

        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .login-card {
            background: #ffffff;
            padding: 40px 30px;
            border-radius: 18px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
            text-align: center;
        }

        .logo-bps img {
            width: 42px;
            margin-bottom: 15px;
        }

        h1 {
            font-size: 26px;
            color: #111827;
            margin-bottom: 6px;
        }

        .subtitle {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 30px;
        }

        label {
            display: block;
            text-align: left;
            font-size: 14px;
            margin-bottom: 6px;
            color: #374151;
            font-weight: 500;
        }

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

        input:focus {
            border-color: #ff7a00;
        }

        .password-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .forgot {
            font-size: 13px;
            color: #ff7a00;
            text-decoration: none;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #374151;
            margin: 15px 0 25px;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: #ff7a00;
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #e96c00;
        }

        .signup {
            margin-top: 25px;
            font-size: 14px;
            color: #6b7280;
        }

        .signup a {
            color: #ff7a00;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-card">

        <div class="logo-bps">
            <img src="{{ asset('images/logo-bps.png') }}" alt="Logo BPS">
        </div>

        <h1>Log in to your account</h1>
        <p class="subtitle">
            Enter your email and password below to log in
        </p>

        <form method="POST" action="/login">
            @csrf

            <label>Email address</label>
            <input type="email" name="email" placeholder="email@example.com" required>

            <div class="password-row">
                <label>Password</label>
                <a href="#" class="forgot">Forgot your password?</a>
            </div>

            <input type="password" name="password" placeholder="Password" required>

            <div class="remember">
                <input type="checkbox" name="remember">
                <span>Remember me</span>
            </div>

            <button type="submit" class="btn-login">Log in</button>
        </form>

        <div class="signup">
            Don’t have an account?
            <a href="/register">Sign up</a>
        </div>

    </div>
</div>

</body>
</html>
