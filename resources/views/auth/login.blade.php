<!DOCTYPE html>
<html>
<head>
    <title>Login - LSP Widyatama</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="login-page">

<div class="login-container">

    <!-- LOGO -->
    <div class="login-header">
        <img src="{{ asset('images/logo.webp') }}" alt="LSP Widyatama">
    </div>

    <!-- FORM -->
    <form method="POST" action="{{ route('login') }}" class="login-form">
        @csrf

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <div class="remember">
            <input type="checkbox" name="remember">
            <span>Remember me</span>
        </div>

        <button type="submit">Login</button>

        <a href="{{ route('password.request') }}" class="forgot">
            Lupa password?
        </a>

        <a href="{{ route('register') }}" class="register">
            Belum punya akun? Buat akun baru.
        </a>
    </form>

</div>

</body>
</html>