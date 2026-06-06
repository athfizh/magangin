<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — MAGANGIN</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-magangin.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.44.0/tabler-icons.min.css" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-['Plus_Jakarta_Sans',sans-serif] min-h-screen bg-slate-100 text-slate-900">

    <main class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
        {{-- Brand Section --}}
        <section
            class="relative flex min-h-[320px] flex-col justify-between overflow-hidden bg-blue-700 px-6 py-8 text-white sm:px-10 lg:min-h-screen lg:px-14 lg:py-12">
            <div
                class="absolute inset-0 opacity-20 [background-image:linear-gradient(rgba(255,255,255,0.16)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.16)_1px,transparent_1px)] [background-size:44px_44px]">
            </div>
            <div class="absolute inset-x-0 bottom-0 h-32 bg-blue-900/20"></div>

            <div class="relative z-10 flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-white shadow-sm">
                    <img src="{{ asset('logo/jti-logo.png') }}" alt="Logo Jurusan Teknologi Informasi"
                        class="h-9 w-9 object-contain">
                </div>
                <div>
                    <p class="text-sm font-medium text-blue-100">Jurusan Teknologi Informasi</p>
                    <h1 class="text-xl font-semibold text-white">MAGANGIN</h1>
                </div>
            </div>

            <div class="relative z-10 max-w-xl py-10 lg:py-0">
                <h2 class="text-3xl font-semibold leading-tight text-white sm:text-4xl lg:text-5xl">
                    Kelola proses magang mahasiswa dalam satu alur terpadu.
                </h2>
                <p class="mt-5 max-w-xl font-light text-sm leading-7 text-blue-50 sm:text-base">
                    Masuk untuk mengakses profil, lowongan, pendaftaran, logbook, dan pemantauan progres magang sesuai
                    peran akun kamu.
                </p>
            </div>

            <div class="relative z-10 grid gap-3 sm:grid-cols-3">
                <div class="rounded-lg border border-white/15 bg-white/10 p-4 shadow-sm backdrop-blur">
                    <div class="mb-4 flex h-9 w-9 items-center justify-center rounded-lg bg-yellow-300 text-slate-950">
                        <i class="ti ti-users text-xl"></i>
                    </div>
                    <p class="mt-2 text-xs leading-5 text-blue-50">Akses sesuai kebutuhan pengguna</p>
                </div>
                <div class="rounded-lg border border-white/15 bg-white/10 p-4 shadow-sm backdrop-blur">
                    <div class="mb-4 flex h-9 w-9 items-center justify-center rounded-lg bg-white text-blue-700">
                        <i class="ti ti-school text-xl"></i>
                    </div>
                    <p class="mt-2 text-xs leading-5 text-blue-50">Pusat layanan magang mahasiswa</p>
                </div>
                <div class="rounded-lg border border-white/15 bg-white/10 p-4 shadow-sm backdrop-blur">
                    <div class="mb-4 flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-300 text-slate-950">
                        <i class="ti ti-clock-24 text-xl"></i>
                    </div>
                    <p class="mt-2 text-xs leading-5 text-blue-50">Akses data dan progres magang</p>
                </div>
            </div>
        </section>

        {{-- Login Form Section --}}
        <section class="flex items-center justify-center px-5 py-10 sm:px-8 lg:px-12">
            <div class="w-full max-w-md">
                <div class="mb-8">
                    <a href="{{ route('home') }}"
                        class="mb-8 inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition-colors hover:text-blue-700">
                        <span aria-hidden="true">&larr;</span>
                        Kembali ke Beranda
                    </a>
                    <h2 class="mt-2 text-3xl font-semibold text-slate-950">Masuk ke MAGANGIN</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-500">
                        Gunakan username dan password yang sudah terdaftar untuk melanjutkan.
                    </p>
                </div>

                {{-- General errors (unauthorized, inactive, etc.) --}}
                @if ($errors->any() && !$errors->has('username'))
                    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-600"
                        role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" id="login-form">
                    @csrf

                    <div class="mb-5">
                        <label for="username" class="mb-2 block text-sm font-medium text-slate-800">Username</label>
                        <input id="username" type="text" name="username" value="{{ old('username') }}" required
                            autofocus autocomplete="username" placeholder="Masukkan username"
                            class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition-all hover:border-gray-300 focus:border-blue-600 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.08)]">
                        @error('username')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="password" class="mb-2 block text-sm font-medium text-slate-800">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition-all hover:border-gray-300 focus:border-blue-600 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.08)]">
                        @error('password')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" id="btn-login"
                        class="w-full rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-medium text-white transition-all hover:bg-blue-800 hover:shadow-[0_8px_20px_rgba(29,78,216,0.22)] focus:outline-none focus:ring-4 focus:ring-blue-100">
                        Masuk
                    </button>
                </form>

                <p class="mt-6 text-center text-xs leading-5 text-slate-500">
                    Akun mahasiswa menggunakan NIM sebagai username. Hubungi admin jurusan jika akses akun bermasalah.
                </p>
            </div>
        </section>
    </main>

</body>

</html>
