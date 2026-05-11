<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — MAGANGIN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-['Google_Sans',sans-serif] min-h-screen flex items-center justify-center bg-[#F3F4F4]">

    <div class="bg-white rounded-3xl p-10 w-full max-w-xl border border-gray-300">
        <div class="text-center space-y-4 mb-7">
            <img src="{{ asset('logo/jti-logo.png') }}" class="w-20 h-20 mx-auto"/>
            <div class="text-2xl font-medium text-slate-900 tracking-[-0.03em]">MAGANGIN</div>
            <p class="text-sm max-w-[85%] mx-auto font-light text-gray-500 ">Sistem Informasi Manajemen Magang Mahasiswa Jurusan Teknologi Informasi - Politeknik Negeri Malang.</p>
        </div>

        {{-- General errors (unauthorized, inactive, etc.) --}}
        @if ($errors->any() && !$errors->has('username'))
            <div class="bg-red-50 border border-red-200 rounded-[10px] px-4 py-3 mb-5 text-red-500 text-sm" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" id="login-form">
            @csrf

            <div class="mb-5">
                <label for="username" class="block text-base font-medium mb-1.5 text-slate-800">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus
                    autocomplete="username" placeholder="Masukkan username"
                    class="w-full px-4 py-3 border-[1.5px] border-gray-200 rounded-[10px] text-[0.95rem] text-gray-800 bg-white transition-all outline-none focus:border-blue-600 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.12)]">
                @error('username')
                    <p class="text-red-500 text-[0.8rem] mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label for="password" class="block text-base font-medium mb-1.5 text-slate-800">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    placeholder="Masukkan password"
                    class="w-full px-4 py-3 border-[1.5px] border-gray-200 rounded-[10px] text-[0.95rem] text-gray-800 bg-white transition-all outline-none focus:border-blue-600 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.12)]">
                @error('password')
                    <p class="text-red-500 text-[0.8rem] mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-2 mb-6 text-[0.875rem] text-gray-600">
                <input type="checkbox" id="remember" name="remember"
                    class="w-4 h-4 rounded border-gray-300 text-blue-600">
                <label for="remember" class="m-0 font-normal">Ingat saya</label>
            </div>

            <button type="submit" id="btn-login"
                class="w-full py-3.5 bg-blue-600/50 hover:bg-blue-600 text-white border-none rounded-lg text-base font-normal cursor-pointer transition-all duration-250 hover:shadow-[0_6px_16px_rgba(37,99,235,0.35)] hover:-translate-y-[1px]">
                Masuk
            </button>
        </form>

        <a href="{{ route('home') }}"
            class="block text-center mt-5 text-[0.85rem] underline text-gray-600 hover:text-blue-700">Kembali ke
            Beranda</a>
    </div>

</body>

</html>