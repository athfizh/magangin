<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — MAGANGIN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset("css/login.css") }}">
</head>

<body>

    <div class="card">
        <div class="brand">
            <div class="brand-name">SIMA<span>GANG</span></div>
            <div class="brand-sub">Sistem Informasi Manajemen Magang</div>
        </div>

        <h1>Selamat Datang</h1>
        <p class="subtitle">Masuk ke akun Anda untuk melanjutkan.</p>

        {{-- General errors (unauthorized, inactive, etc.) --}}
        @if ($errors->any() && !$errors->has('username'))
            <div class="alert" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" id="login-form">
            @csrf

            <div class="form-group">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus
                    autocomplete="username" placeholder="Masukkan username">
                @error('username')
                    <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    placeholder="Masukkan password">
                @error('password')
                    <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            <div class="remember-row">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember" style="margin:0; font-weight:400;">Ingat saya</label>
            </div>

            <button type="submit" class="btn-submit" id="btn-login">Masuk</button>
        </form>

        <a href="{{ route('home') }}" class="back-link">← Kembali ke Beranda</a>
    </div>

</body>

</html>