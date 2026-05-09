@extends('layouts.main')

@section('title', 'MAGANGIN - Sistem Informasi Manajemen Magang')


@section('content')

    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-white">

        <!-- Background blobs -->
        <div
            class="absolute top-0 right-0 w-[600px] h-[600px] bg-blue-50 rounded-full opacity-60 blur-3xl -translate-y-1/3 translate-x-1/4 pointer-events-none">
        </div>
        <div
            class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-indigo-50 rounded-full opacity-50 blur-3xl translate-y-1/2 -translate-x-1/4 pointer-events-none">
        </div>

        <div class="relative max-w-[1400px] mx-auto px-6 md:px-12 lg:px-20 pt-16 pb-20 md:pt-20 md:pb-28">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-8 items-center">

                <!-- LEFT: Text Content -->
                <div class="flex flex-col gap-6">

                    <!-- Badge -->
                    <div
                        class="animate-fade-up delay-100 inline-flex self-start items-center gap-2 bg-amber-50 border border-amber-200 text-amber-700 text-sm font-semibold px-4 py-2 rounded-full">
                        <span class="text-amber-500 text-xs">✦</span>
                        JTI Career Center
                        <span class="text-amber-500 text-xs">✦</span>
                    </div>

                    <!-- Heading -->
                    <div class="animate-fade-up delay-200">
                        <h1
                            class="text-4xl md:text-5xl lg:text-[52px] font-extrabold leading-tight tracking-tight text-gray-900">
                            Connecting you to top
                            <span class="text-blue-600">internships</span>
                            <span class="text-gray-900"> with JTI partners.</span><br />
                        </h1>
                    </div>

                    <!-- Subtext -->
                    <p class="animate-fade-up delay-300 text-gray-500 text-base 2xl:text-lg leading-relaxed max-w-lg">
                        Magangin, platform yang membantu mahasiswa Jurusan Teknologi Informasi menemukan dan mengelola
                        kesempatan magang dengan mudah, dan terarah.
                    </p>

                    <!-- CTAs -->
                    <div class="animate-fade-up delay-400 flex flex-wrap items-center gap-3">
                        <a href="#lowongan"
                            onclick="document.getElementById('lowongan').scrollIntoView({behavior:'smooth'}); return false;"
                            class="btn-primary bg-blue-600 hover:bg-blue-700 active:scale-95 text-white font-medium text-sm 2xl:text-base px-6 py-3 rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md shadow-blue-200 no-underline cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Cari Lowongan
                        </a>
                        <a href="#how-it-works"
                            onclick="document.getElementById('how-it-works').scrollIntoView({behavior:'smooth'}); return false;"
                            class="border border-gray-300 hover:border-blue-400 hover:text-blue-600 active:scale-95 text-gray-700 font-medium text-sm 2xl:text-base px-6 py-3 rounded-xl transition-all duration-200 flex items-center gap-2 no-underline cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            Panduan
                        </a>
                    </div>

                    <!-- Stats row -->
                    <div class="animate-fade-up delay-500 flex flex-wrap gap-6 pt-2">
                        <div class="flex flex-col">
                            <span class="text-2xl font-extrabold text-gray-900">240+</span>
                            <span class="text-xs text-gray-500 font-normal">Lowongan Tersedia</span>
                        </div>
                        <div class="w-px bg-gray-200"></div>
                        <div class="flex flex-col">
                            <span class="text-2xl font-extrabold text-gray-900">1,200+</span>
                            <span class="text-xs text-gray-500 font-normal">Mahasiswa Terdaftar</span>
                        </div>
                        <div class="w-px bg-gray-200"></div>
                        <div class="flex flex-col">
                            <span class="text-2xl font-extrabold text-gray-900">98%</span>
                            <span class="text-xs text-gray-500 font-normal">Kepuasan Pengguna</span>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Visual Cards -->
                <div class="relative flex items-center justify-center min-h-[420px] lg:min-h-[480px]">

                    <!-- Main person card (top right) -->
                    <div
                        class="animate-pop delay-300 card-float absolute top-0 right-0 lg:right-4 w-40 h-44 md:w-48 md:h-52 rounded-2xl overflow-hidden shadow-xl border-2 border-white">
                        <div
                            class="w-full h-full bg-gradient-to-br from-blue-100 to-blue-200 flex items-end justify-center p-2">
                            <!-- Illustrated person silhouette -->
                            <svg viewBox="0 0 120 140" class="w-full" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="30" y="0" width="60" height="140" rx="12" fill="#bfdbfe" opacity="0.4" />
                                <circle cx="60" cy="38" r="22" fill="#1e40af" opacity="0.15" />
                                <circle cx="60" cy="35" r="18" fill="#1d4ed8" />
                                <ellipse cx="60" cy="95" rx="28" ry="36" fill="#1e40af" opacity="0.9" />
                                <rect x="45" y="60" width="30" height="20" rx="4" fill="#1d4ed8" />
                                <!-- binoculars / briefcase icon -->
                                <circle cx="60" cy="35" r="10" fill="#93c5fd" />
                                <rect x="50" y="55" width="20" height="4" rx="2" fill="#bfdbfe" />
                            </svg>
                        </div>
                    </div>

                    <!-- Person 2 card (bottom left) -->
                    <div
                        class="animate-pop delay-500 card-float-delay absolute bottom-10 left-0 lg:left-16 w-36 h-40 md:w-44 md:h-48 rounded-2xl overflow-hidden shadow-xl border-2 border-white">
                        <div
                            class="w-full h-full bg-gradient-to-br from-pink-100 to-rose-200 flex items-end justify-center p-2">
                            <svg viewBox="0 0 110 130" class="w-full" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="10" y="0" width="90" height="130" rx="12" fill="#fce7f3" opacity="0.5" />
                                <circle cx="55" cy="38" r="20" fill="#ec4899" />
                                <circle cx="55" cy="34" r="15" fill="#fce7f3" />
                                <rect x="25" y="56" width="60" height="50" rx="8" fill="#be185d" opacity="0.85" />
                                <rect x="40" y="52" width="30" height="10" rx="4" fill="#ec4899" />
                                <circle cx="55" cy="33" r="8" fill="#fbcfe8" />
                            </svg>
                        </div>
                    </div>

                    <!-- Floating card: Available Jobs -->
                    <div
                        class="animate-pop delay-200 card-float-slow absolute top-6 left-4 lg:left-20 bg-white rounded-2xl shadow-lg border border-gray-100 px-4 py-3 flex items-center gap-3 min-w-[160px]">
                        <div class="w-9 h-9 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-400 font-medium">Available Internships</p>
                            <p class="text-base font-extrabold text-gray-900 leading-tight">240+</p>
                        </div>
                        <div class="w-7 h-7 bg-pink-100 rounded-full flex items-center justify-center ml-auto">
                            <svg class="w-3.5 h-3.5 text-pink-500" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Floating card: Resume Builder -->
                    <div
                        class="animate-pop delay-400 card-float absolute top-[50%] left-8 lg:left-4 bg-white rounded-2xl shadow-lg border border-gray-100 px-4 py-3 flex items-center gap-3 min-w-[150px] -translate-y-1/2">
                        <div class="w-9 h-9 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-400 font-medium">Logbooks & Reports</p>
                            <p class="text-base font-extrabold text-green-600 leading-tight">Digital</p>
                        </div>
                    </div>

                    <!-- Floating card: Company logos -->
                    <div
                        class="animate-pop delay-600 card-float-delay absolute top-[42%] right-0 lg:right-2 bg-white rounded-2xl shadow-lg border border-gray-100 px-4 py-3 -translate-y-1/2">
                        <p class="text-[10px] text-gray-400 font-medium mb-2">Partner Companies</p>
                        <div class="flex items-center gap-2">
                            <!-- Heart/Kerjabilitas-like icon -->
                            <div class="w-7 h-7 bg-red-100 rounded-lg flex items-center justify-center">
                                <svg class="w-3.5 h-3.5 text-red-500" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                                </svg>
                            </div>
                            <!-- Jobstreet J -->
                            <div class="w-7 h-7 bg-green-100 rounded-lg flex items-center justify-center">
                                <span class="text-green-700 font-extrabold text-xs">J</span>
                            </div>
                            <!-- Microsoft grid -->
                            <div class="w-7 h-7 bg-blue-50 rounded-lg grid grid-cols-2 gap-0.5 p-1.5">
                                <div class="bg-red-500 rounded-[1px]"></div>
                                <div class="bg-green-500 rounded-[1px]"></div>
                                <div class="bg-blue-500 rounded-[1px]"></div>
                                <div class="bg-yellow-400 rounded-[1px]"></div>
                            </div>
                            <!-- Google G -->
                            <div
                                class="w-7 h-7 bg-gray-50 rounded-lg flex items-center justify-center border border-gray-100">
                                <span class="font-extrabold text-xs"
                                    style="background: linear-gradient(135deg, #4285F4, #EA4335, #FBBC05, #34A853); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">G</span>
                            </div>
                        </div>
                    </div>

                    <!-- Floating card: Free Training -->
                    <div
                        class="animate-pop delay-700 card-float-slow absolute bottom-10 right-0 lg:right-2 bg-white rounded-2xl shadow-lg border border-gray-100 px-4 py-3 min-w-[190px]">
                        <div class="flex items-center gap-3 mb-2.5">
                            <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 font-medium">One-on-One Mentorship</p>
                                <p class="text-sm font-bold text-gray-900 leading-tight">Find Your Industry</p>
                            </div>
                        </div>
                        <!-- Mini avatars -->
                        <div class="flex items-center">
                            <div class="flex -space-x-2">
                                <div
                                    class="w-6 h-6 rounded-full bg-pink-400 border-2 border-white flex items-center justify-center text-[8px] text-white font-bold">
                                    A</div>
                                <div
                                    class="w-6 h-6 rounded-full bg-blue-500 border-2 border-white flex items-center justify-center text-[8px] text-white font-bold">
                                    B</div>
                                <div
                                    class="w-6 h-6 rounded-full bg-amber-400 border-2 border-white flex items-center justify-center text-[8px] text-white font-bold">
                                    C</div>
                                <div
                                    class="w-6 h-6 rounded-full bg-green-500 border-2 border-white flex items-center justify-center text-[8px] text-white font-bold">
                                    D</div>
                            </div>
                            <span class="ml-2 text-[10px] text-gray-500 font-medium">+128 mitra</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Mitra Section -->
    <section class=" py-20 bg-white overflow-hidden" aria-label="Perusahaan mitra MAGANGIN">
        <div class="relative flex overflow-x-hidden group">
            <div
                class="animate-[marquee_30s_linear_infinite] flex whitespace-nowrap items-center group-hover:[animation-play-state:paused]">
                {{-- Set 1 --}}
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">cmlabs</span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Amerta Indah Otsuka</span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Peruri</span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Petrokimia Gresik</span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Elux Space</span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Utero Technology</span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Indolakto</span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Grab</span>
                {{-- Set 2 (duplikat untuk seamless loop) --}}
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">cmlabs</span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Amerta Indah Otsuka</span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Peruri</span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Petrokimia Gresik</span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Elux Space</span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Utero Technology</span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Indolakto</span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Grab</span>
            </div>

            <style>
                @keyframes marquee {
                    0% {
                        transform: translateX(0);
                    }

                    100% {
                        transform: translateX(-50%);
                    }
                }
            </style>
        </div>
    </section>

    <!-- How it Works Section -->
    <section id="how-it-works" class="w-full max-w-[1400px] mx-auto  px-6 md:px-12 lg:px-20 py-12 md:py-16 xl:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-5 min-h-[560px]">

            <!-- LEFT — Image column -->
            <div
                class="anim-left lg:col-span-2 relative overflow-hidden min-h-[320px] lg:min-h-[560px] rounded-2xl border border-gray-200">
                <img src="{{ asset('images/hero-background.png') }}" alt="Mahasiswa bekerja dengan laptop"
                    class="absolute inset-0 w-full h-full object-cover object-center" loading="lazy" />

            </div>

            <!-- RIGHT — Steps column -->
            <div class="anim-right lg:col-span-3 bg-white flex flex-col justify-center px-8 md:px-12 py-12">

                <h3 class="text-3xl md:text-4xl font-semibold text-gray-900 tracking-tight leading-tight mb-2">
                    Mulai dalam 4 Langkah
                </h3>
                <p class="text-gray-500 text-base 2xl:text-lg  mb-10 leading-relaxed ">
                    Dari login hingga konfirmasi magang, semuanya mudah dan cepat di <span
                        class="font-bold text-blue-700">Magangin</span>.
                </p>

                <!-- Steps -->
                <div class="flex flex-col gap-y-7">

                    <!-- Step 1 -->
                    <div class="flex items-start gap-6">
                        <div class="flex flex-col items-center w-10 flex-shrink-0">
                            <div
                                class="icon-box w-11 h-11 rounded-xl bg-blue-100   flex items-center justify-center shrink-0 relative z-10">
                                <i class="ti ti-login text-blue-600 text-lg"></i>
                            </div>
                            <div class="step-connector mt-1 mb-1"></div>
                        </div>
                        <div class="flex-1">
                            <p class="text-base md:text-lg font-semibold text-gray-900 mb-1 leading-snug">Login
                                dengan Akun JTI</p>
                            <p class="text-sm md:text-base text-gray-500 leading-relaxed">Masuk ke akun mahasiswa
                                menggunakan kredensial JTI kampusmu dengan aman dan mudah.</p>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="flex items-start gap-6">
                        <div class="flex flex-col items-center w-10 flex-shrink-0">
                            <div
                                class="icon-box w-11 h-11 rounded-xl bg-blue-100   flex items-center justify-center shrink-0 relative z-10">
                                <i class="ti ti-upload text-blue-600 text-lg"></i>
                            </div>
                            <div class="step-connector mt-1 mb-1"></div>
                        </div>
                        <div class="flex-1">
                            <p class="text-base md:text-lg font-semibold text-gray-900 mb-1 leading-snug">Lengkapi
                                Profil & Dokumen</p>
                            <p class="text-sm md:text-base text-gray-500 leading-relaxed">Isi data akademik, upload
                                CV, KHS, dan portofolio terbaikmu agar menonjol di mata rekruiter.</p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="flex items-start gap-6">
                        <div class="flex flex-col items-center w-10 flex-shrink-0">
                            <div
                                class="icon-box w-11 h-11 rounded-xl bg-blue-100   flex items-center justify-center shrink-0 relative z-10">
                                <i class="ti ti-search text-blue-600 text-lg"></i>
                            </div>
                            <div class="step-connector mt-1 mb-1"></div>
                        </div>
                        <div class="flex-1">
                            <p class="text-base md:text-lg font-semibold text-gray-900 mb-1 leading-snug">Cari &
                                Lamar Posisi Magang</p>
                            <p class="text-sm md:text-base text-gray-500 leading-relaxed">Temukan posisi magang
                                sesuai jurusan dan kirim lamaranmu dengan mudah hanya dalam beberapa klik.</p>
                        </div>
                    </div>

                    <!-- Step 4 — success -->
                    <div class="flex items-start gap-6">
                        <div class="flex flex-col items-center w-10 flex-shrink-0">
                            <div
                                class="icon-box w-11 h-11 rounded-lg bg-green-600 flex items-center justify-center shrink-0 relative z-10">
                                <i class="ti ti-check text-white text-lg"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p class="text-base md:text-lg font-semibold text-gray-900 mb-1 leading-snug">Terima
                                Konfirmasi & Mulai Magang!</p>
                            <p class="text-sm md:text-base text-gray-500 leading-relaxed">Tunggu konfirmasi
                                penerimaan dan bersiaplah memulai magang impianmu bersama perusahaan terpilih!</p>
                        </div>
                    </div>

                </div>

            </div>
        </div>


    </section>

    {{-- ── LOWONGAN ── --}}
    <section id="lowongan" class="py-20 bg-white">

        <div class="max-w-7xl mx-auto px-6">
            <div class="mb-10 text-center">
                <h3 class="text-3xl md:text-4xl font-semibold text-gray-900 tracking-tight leading-tight mb-5">
                    Temukan Karier yang paling Sesuai untuk Kamu
                </h3>
                <p class="text-gray-500 text-base 2xl:text-lg  mb-10 leading-relaxed max-w-3xl mx-auto ">
                    <span class="font-semibold text-blue-700">Magangin</span> menampilkan berbagai peluang yang sesuai
                    dengan keterampilan dan ambisi Kamu. Daftar hari ini dan
                    ambil langkah berikutnya menuju karier Impian. Masa depan Kamu dimulai di sini.
                </p>
            </div>

            {{-- Search + Filter Bar --}}
            <div class="my-10">
                <form method="GET" action="{{ route('home') }}#lowongan"
                    class="flex flex-col sm:flex-row gap-3 bg-[#F3F4F4] border border-gray-200 rounded-lg p-3">

                    {{-- Search Input --}}
                    <div class="flex items-center gap-2 flex-1 bg-white rounded-md px-4 py-2.5 border border-gray-200">
                        <i class="ti ti-search text-gray-500 text-lg"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari posisi, atau perusahaan..."
                            class="flex-1 text-sm text-slate-700 placeholder-slate-400 bg-transparent outline-none" />
                    </div>

                    {{-- Search Button --}}
                    <button type="submit"
                        class="flex items-center justify-center px-5 py-2.5 bg-blue-700 text-white text-sm font-medium rounded-md hover:bg-blue-800 transition duration-200 active:scale-95">
                        <i class="ti ti-search text-white text-lg"></i>
                        <span class="ml-2">Cari</span>
                    </button>
                </form>

                {{-- Filter Panel (collapsed by default) --}}
                <div class=" mt-2 bg-[#F3F4F4] border border-gray-200 rounded-lg p-4">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">

                        <!-- <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1.5">Lokasi</label>
                            <select
                                class="w-full bg-white border border-gray-200 rounded-md px-3 py-2 text-sm text-slate-600 outline-none">
                                <option>Semua Kota</option>
                                <option>Jakarta</option>
                                <option>Bandung</option>
                                <option>Surabaya</option>
                                <option>Yogyakarta</option>
                                <option>Remote</option>
                            </select>
                        </div> -->
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1.5">Status</label>
                            <select
                                class="w-full bg-white border border-gray-200 rounded-md px-3 py-2 text-sm text-slate-600 outline-none">
                                <option>Semua Status</option>
                                <option>Buka</option>
                                <option>Tutup</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 mt-3 pt-3 border-t border-gray-200">
                        <button class="text-sm text-gray-500 hover:text-slate-700 px-3 py-2 rounded-md transition">Reset
                            Filter</button>
                        <button
                            class="text-sm bg-blue-700 text-white px-4 py-2 rounded-md hover:bg-blue-800 transition">Terapkan</button>
                    </div>
                </div>
            </div>

            {{-- Notifikasi Session --}}
            @if (session('success'))
                <div
                    class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-start gap-3">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex items-start gap-3">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-sm font-medium">{{ session('error') }}</p>
                </div>
            @endif

            {{-- Job Cards Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

                @forelse ($vacancies as $vacancy)
                    <article
                        class="bg-white border border-gray-200 rounded-xl p-5 hover:shadow-md transition duration-200 flex flex-col">

                        {{-- Header: Logo + Nama & Perusahaan --}}
                        <div class="flex items-start gap-3 mb-5">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-content-center shrink-0 overflow-hidden">
                                @if($vacancy->mitra->logo)
                                    <img src="{{ asset('storage/' . $vacancy->mitra->logo) }}" alt="{{ $vacancy->mitra->name }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <span class="text-white font-semibold text-sm flex items-center justify-center w-full h-full">
                                        {{ strtoupper(substr($vacancy->mitra->name, 0, 2)) }}
                                    </span>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-base font-medium text-gray-900 leading-tight truncate">
                                    {{ count($vacancy->position ?? []) > 0 ? $vacancy->position[0] : 'Open Position' }}
                                    @if (count($vacancy->position ?? []) > 1)
                                        <span
                                            class="ml-3.5 inline-flex text-xs 2xl:text-sm text-gray-800 font-medium bg-gray-100 items-center justify-center px-2 py-1 rounded-full">+{{ count($vacancy->position) - 1 }}</span>
                                    @endif
                                </p>
                                <p class="text-sm text-gray-500 mt-0.5">{{ $vacancy->mitra->name }}</p>
                            </div>
                        </div>

                        {{-- Tags: Lokasi, Gaji, Tipe --}}
                        <div class="flex flex-wrap gap-1.5 mb-5">
                            <span
                                class="inline-flex items-center gap-1 text-xs text-slate-500 bg-gray-50 border border-gray-200 px-2.5 py-1 rounded-full">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.242-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                {{ $vacancy->mitra->address ?? 'Remote' }}
                            </span>
                            <span class="text-xs text-slate-500 bg-gray-50 border border-gray-200 px-2.5 py-1 rounded-full">
                                Magang
                            </span>
                        </div>

                        {{-- Deskripsi singkat --}}
                        @if($vacancy->description ?? null)
                            <div class="text-gray-500 text-xs 2xl:text-sm">
                                {!! Str::limit($vacancy->description, 100) !!}
                            </div>
                        @endif

                        {{-- Info buka & kuota --}}
                        <p class="text-xs text-gray-400 mt-5 mb-5">
                            <span class="text-gray-600 font-medium">Buka s/d:</span> {{ $vacancy->end_date->format('d M Y') }}
                            &nbsp;&nbsp;&nbsp;
                            <span class="text-gray-600 font-medium">Kuota:</span> {{ $vacancy->quota }}
                        </p>

                        {{-- Footer: Status + Tombol --}}
                        <div class="border-t border-gray-200 pt-3 flex items-center justify-between gap-2 mt-auto">

                            {{-- Status badge --}}
                            @php
                                $isClosed = now()->gt($vacancy->end_date);
                            @endphp
                            @if($isClosed)
                                <span
                                    class="inline-flex items-center gap-1.5 text-sm font-medium text-red-600 bg-red-50 border border-red-200 px-2.5 py-1.5 rounded-lg">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Tutup
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center gap-1.5 text-sm font-medium text-green-700 bg-green-50 border border-green-200 px-2.5 py-1.5 rounded-lg">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Buka
                                </span>
                            @endif

                            {{-- Tombol Lihat Detail --}}

                            <a href="{{ route('vacancies.show', $vacancy) }}"
                                class="inline-flex items-center gap-1.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 px-3 py-1.5 rounded-lg transition duration-200 no-underline">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                Lihat Detail
                            </a>

                        </div>
                    </article>
                    <!-- <article
                                                                        class="group bg-gray-50 border border-gray-200 rounded-xl p-5 hover:border-blue-300 transition duration-200 flex flex-col gap-4">

                                                                        {{-- Header: Nama Perusahaan + Status Badge --}}
                                                                        <div class="flex flex-wrap items-start justify-between">
                                                                            <div>
                                                                                <p class="text-sm text-slate-900 font-normal mb-2 flex items-center gap-1.5">
                                                                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor"
                                                                                        viewBox="0 0 24 24">
                                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.242-4.243a8 8 0 1111.314 0z">
                                                                                        </path>
                                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                                                    </svg>
                                                                                    {{ $vacancy->company_name }} &mdash; {{ $vacancy->location ?? 'Tidak menyebut lokasi' }}
                                                                                </p>
                                                                                <h3
                                                                                    class="text-base lg:text-lg font-medium text-slate-900 group-hover:text-blue-700 transition duration-150 leading-snug truncate">
                                                                                    {{ count($vacancy->position ?? []) > 0 ? $vacancy->position[0] : 'Open Position' }}
                                                                                    @if (count($vacancy->position ?? []) > 1)
                                                                                        <span class="text-sm text-slate-600 font-normal">
                                                                                            +{{ count($vacancy->position) - 1 }}</span>
                                                                                    @endif
                                                                                </h3>
                                                                            </div>
                                                                        </div>

                                                                        {{-- Tags --}}
                                                                        <div class="flex flex-wrap gap-1.5 mt-1">
                                                                            @foreach(array_slice($vacancy->position ?? [], 0, 3) as $pos)
                                                                                <span
                                                                                    class="text-xs text-blue-700 bg-blue-50 border border-blue-100 px-2.5 py-1 rounded-full font-medium">{{ $pos }}</span>
                                                                            @endforeach
                                                                            @if (count($vacancy->position ?? []) > 3)
                                                                                <span
                                                                                    class="text-xs text-slate-500 bg-gray-50 border border-gray-200 px-2.5 py-1 rounded-full font-medium">...</span>
                                                                            @endif
                                                                        </div>

                                                                        {{-- Footer --}}
                                                                        <div class="flex items-center justify-between mt-auto pt-4">
                                                                            <div class="flex items-center gap-6">
                                                                                <div class="space-y-1">
                                                                                    <p class="text-xs text-slate-800 uppercase tracking-wide font-medium">Buka s/d</p>
                                                                                    <p class="text-sm text-slate-600 font-normal">{{ $vacancy->end_date->format('d M Y') }}</p>
                                                                                </div>
                                                                                <div class="space-y-1">
                                                                                    <p class="text-xs text-slate-800 uppercase tracking-wide font-medium">Kuota</p>
                                                                                    <p class="text-sm text-slate-600 font-normal">{{ $vacancy->quota }}</p>
                                                                                </div>
                                                                            </div>

                                                                            @auth
                                                                                @if(auth()->user()->role === 'student')
                                                                                    <a href="{{ route('vacancies.show', $vacancy) }}"
                                                                                        class="inline-flex items-center gap-2 text-sm font-medium text-blue-700 hover:text-white border border-blue-200 hover:bg-blue-700 hover:border-blue-700 px-3 py-1.5 rounded-lg transition duration-200 no-underline">
                                                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                                                        </svg>
                                                                                        Lihat Detail
                                                                                    </a>
                                                                                @endif
                                                                            @else
                                                                                <a href="{{ route('vacancies.show', $vacancy) }}"
                                                                                    class="inline-flex items-center gap-1.5 text-xs font-medium text-blue-700 hover:text-white border border-blue-200 hover:bg-blue-700 hover:border-blue-700 px-3 py-1.5 rounded-lg transition duration-200 no-underline">
                                                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                                                    </svg>
                                                                                    Lihat Detail
                                                                                </a>
                                                                            @endauth
                                                                        </div>
                                                                    </article> -->
                @empty
                    <div
                        class="col-span-full py-20 flex flex-col items-center justify-center text-center bg-gray-50 border border-gray-100 rounded-2xl">
                        <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                            </path>
                        </svg>
                        <p class="text-sm font-medium text-gray-600 mb-1">Belum ada lowongan yang aktif.</p>
                        <p class="text-xs text-gray-400">Silakan kembali lagi nanti untuk memeriksa peluang magang terbaru.</p>
                    </div>
                @endforelse

            </div>

            {{-- Lihat Semua --}}
            <div class="text-center mt-10">
                <a href="{{ route('list_lowongan.index') }}"
                    class="inline-flex items-center gap-2 px-7 py-2.5 rounded-lg border border-blue-700 text-blue-700 font-medium text-sm hover:bg-blue-700 hover:text-white transition duration-200 active:scale-95">
                    Lihat Semua Lowongan
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>

        </div>
    </section>

    {{-- ── CARA DAFTAR MAGANG (How It Works) — Redesign ── --}}


    {{-- ══════════════════════════════════════════════════
    KENAPA PILIH KAMI — Value Proposition / Why Us
    ══════════════════════════════════════════════════ --}}
    <section id="why-us" class="py-20 bg-background relative overflow-hidden">

        {{-- ── Decorative dot patterns (corners) ── --}}
        <div class="absolute top-0 right-0 w-80 h-80 opacity-50 pointer-events-none select-none">
            <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="why-dots-tr" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                        <circle cx="2" cy="2" r="1.5" fill="#BFDBFE" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#why-dots-tr)" />
            </svg>
        </div>
        <div class="absolute bottom-0 left-0 w-64 h-64 opacity-50 pointer-events-none select-none">
            <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="why-dots-bl" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                        <circle cx="2" cy="2" r="1.5" fill="#BFDBFE" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#why-dots-bl)" />
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">

            {{-- ── Section Header ── --}}
            <div class="text-center space-y-4 mb-14">

                <div class="mb-10 text-center">
                    <h3 class="text-3xl md:text-4xl font-semibold text-gray-900 tracking-tight leading-tight mb-5">
                        Mengapa Memilih <span class="text-blue-700">Magangin</span>
                    </h3>
                    <p class="text-gray-500 text-base 2xl:text-lg  mb-10 leading-relaxed max-w-3xl mx-auto ">
                        <span class="font-semibold text-blue-700">Magangin</span> memudahkan kamu dalam mencari dan mendapatkan kesempatan magang yang sesuai dengan kebutuhan dan kualifikasi Kamu. Berikut beberapa keunggulan yang ditawarkan oleh platform kami:
                    </p>
                </div>

                {{-- ✂ Description removed as requested --}}

            </div>

            {{-- ── Feature Cards Grid (3 × 2) ── --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6">

                {{-- ─ 1. Terverifikasi Kampus ─ --}}
                <div
                    class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm
                                                                                                                                                    hover:shadow-md hover:-translate-y-0.5 transition-all duration-200
                                                                                                                                                    group cursor-default">
                    <div
                        class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center mb-4
                                                                                                                                                        group-hover:bg-blue-200 group-hover:scale-110 transition-all duration-200">
                        <svg class="w-5 h-5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955
                                                                                                                                                             11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29
                                                                                                                                                             9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3
                        class="font-semibold text-slate-800 text-base mb-2
                                                                                                                                                       group-hover:text-blue-700 transition-colors duration-200">
                        Terverifikasi Kampus
                    </h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Semua lowongan terverifikasi langsung oleh pihak kampus untuk menjamin
                        kualitas dan keamanan setiap mahasiswa.
                    </p>
                </div>

                {{-- ─ 2. Sesuai Kurikulum ─ --}}
                <div
                    class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm
                                                                                                                                                    hover:shadow-md hover:-translate-y-0.5 transition-all duration-200
                                                                                                                                                    group cursor-default">
                    <div
                        class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center mb-4
                                                                                                                                                        group-hover:bg-blue-200 group-hover:scale-110 transition-all duration-200">
                        <svg class="w-5 h-5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13
                                                                                                                                                             C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477
                                                                                                                                                             14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247
                                                                                                                                                             18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3
                        class="font-semibold text-slate-800 text-base mb-2
                                                                                                                                                       group-hover:text-blue-700 transition-colors duration-200">
                        Sesuai Kurikulum
                    </h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Posisi disesuaikan dengan program studi dan SKS magang untuk mendukung
                        pencapaian akademikmu secara optimal.
                    </p>
                </div>

                

                {{-- ─ 4. Surat Pengantar Otomatis (+ badge "Populer") ─ --}}
                <div
                    class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm
                                                                                                                                                    hover:shadow-md hover:-translate-y-0.5 transition-all duration-200
                                                                                                                                                    group cursor-default relative">
                    <div
                        class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center mb-4
                                                                                                                                                        group-hover:bg-blue-200 group-hover:scale-110 transition-all duration-200">
                        <svg class="w-5 h-5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0
                                                                                                                                                             01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3
                        class="font-semibold text-slate-800 text-base mb-2
                                                                                                                                                       group-hover:text-blue-700 transition-colors duration-200">
                        Laporan Magang Digital
                    </h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Generate dokumen laporan magang resmi secara otomatis yang langsung dapat
                        diunduh dan diverifikasi digital oleh kampus.
                    </p>
                </div>

                {{-- ─ 5. Mentorship Support ─ --}}
                <div
                    class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm
                                                                                                                                                    hover:shadow-md hover:-translate-y-0.5 transition-all duration-200
                                                                                                                                                    group cursor-default">
                    <div
                        class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center mb-4
                                                                                                                                                        group-hover:bg-blue-200 group-hover:scale-110 transition-all duration-200">
                        <svg class="w-5 h-5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283
                                                                                                                                                             -.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283
                                                                                                                                                             .356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016
                                                                                                                                                             0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3
                        class="font-semibold text-slate-800 text-base mb-2
                                                                                                                                                       group-hover:text-blue-700 transition-colors duration-200">
                        Mentorship Support
                    </h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Dapatkan pendampingan langsung dari supervisor dan mentor perusahaan
                        mitra selama seluruh periode magang berlangsung.
                    </p>
                </div>

            </div>

        </div>
    </section>

    {{-- ── JS: Tab Filter ── --}}
    @push('scripts')

        <script>
            lucide.createIcons();
        </script>
    @endpush

@endsection