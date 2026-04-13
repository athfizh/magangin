<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — MAGANGIN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-['Plus_Jakarta_Sans',sans-serif] bg-gradient-to-br from-blue-50 to-white min-h-screen flex items-center justify-center p-6 text-gray-900">

    <div class="bg-white rounded-[20px] p-10 w-full max-w-[420px] shadow-[0_20px_60px_rgba(37,99,235,0.12)] border border-blue-100">
        <div class="text-center mb-8">
            <div class="text-[2rem] font-extrabold text-blue-600 tracking-[-0.03em]">MAGA<span class="text-gray-800">NGIN</span></div>
            <div class="text-[0.85rem] text-gray-600 mt-1">Sistem Informasi Manajemen Magang</div>
        </div>

        <h1 class="text-xl font-bold mb-1.5">Selamat Datang</h1>
        <p class="text-[0.9rem] text-gray-600 mb-7">Masuk ke akun Anda untuk melanjutkan.</p>

        {{-- General errors (unauthorized, inactive, etc.) --}}
        @if ($errors->any() && !$errors->has('username'))
            <div class="bg-red-50 border border-red-200 rounded-[10px] px-4 py-3 mb-5 text-red-500 text-sm" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" id="login-form">
            @csrf

            <div class="mb-5">
                <label for="username" class="block text-[0.85rem] font-semibold mb-1.5 text-gray-800">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus
                    autocomplete="username" placeholder="Masukkan username"
                    class="w-full px-4 py-3 border-[1.5px] border-blue-100 rounded-[10px] text-[0.95rem] text-gray-800 bg-white transition-all outline-none focus:border-blue-600 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.12)]">
                @error('username')
                    <p class="text-red-500 text-[0.8rem] mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label for="password" class="block text-[0.85rem] font-semibold mb-1.5 text-gray-800">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    placeholder="Masukkan password"
                    class="w-full px-4 py-3 border-[1.5px] border-blue-100 rounded-[10px] text-[0.95rem] text-gray-800 bg-white transition-all outline-none focus:border-blue-600 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.12)]">
                @error('password')
                    <p class="text-red-500 text-[0.8rem] mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-2 mb-6 text-[0.875rem] text-gray-600">
                <input type="checkbox" id="remember" name="remember" class="w-4 h-4 rounded border-gray-300 text-blue-600">
                <label for="remember" class="m-0 font-normal">Ingat saya</label>
            </div>

            <button type="submit" id="btn-login" 
                class="w-full py-[0.875rem] bg-blue-600 text-white border-none rounded-[10px] text-base font-bold cursor-pointer transition-all duration-250 hover:bg-blue-700 hover:shadow-[0_6px_16px_rgba(37,99,235,0.35)] hover:-translate-y-[1px]">
                Masuk
            </button>
        </form>

        <a href="{{ route('home') }}" class="block text-center mt-5 text-[0.85rem] text-gray-600 no-underline hover:text-blue-600">← Kembali ke Beranda</a>
    </div>

</body>

</html>