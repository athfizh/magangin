@extends('layouts.main')

@section('title', 'MAGANGIN - Sistem Informasi Manajemen Magang')

@push('styles')
    <style>
        @keyframes heroFadeUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes heroPop {
            from {
                opacity: 0;
                transform: scale(0.96);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-fade-up {
            animation: heroFadeUp 0.7s ease-out both;
        }

        .animate-pop {
            animation: heroPop 0.65s ease-out both;
        }

        .delay-100 {
            animation-delay: 100ms;
        }

        .delay-200 {
            animation-delay: 200ms;
        }

        .delay-300 {
            animation-delay: 300ms;
        }

        .delay-400 {
            animation-delay: 400ms;
        }

        .delay-500 {
            animation-delay: 500ms;
        }

        .delay-600 {
            animation-delay: 600ms;
        }

        .delay-700 {
            animation-delay: 700ms;
        }

        @media (min-width: 1024px) {
            @keyframes heroFloat {

                0%,
                100% {
                    transform: translate3d(0, 0, 0);
                }

                50% {
                    transform: translate3d(0, -12px, 0);
                }
            }

            @keyframes heroFloatShift {

                0%,
                100% {
                    transform: translate3d(0, 0, 0);
                }

                50% {
                    transform: translate3d(8px, -10px, 0);
                }
            }

            @keyframes heroFloatSlow {

                0%,
                100% {
                    transform: translate3d(0, 0, 0);
                }

                50% {
                    transform: translate3d(-6px, -14px, 0);
                }
            }

            .card-float {
                animation: heroPop 0.65s ease-out both, heroFloat 5.6s ease-in-out 0.9s infinite;
                will-change: transform;
            }

            .card-float-delay {
                animation: heroPop 0.65s ease-out both, heroFloatShift 6.4s ease-in-out 1.1s infinite;
                will-change: transform;
            }

            .card-float-slow {
                animation: heroPop 0.65s ease-out both, heroFloatSlow 7.2s ease-in-out 1.3s infinite;
                will-change: transform;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-fade-up,
            .animate-pop,
            .card-float,
            .card-float-delay,
            .card-float-slow {
                animation: none !important;
            }
        }
    </style>
@endpush

@section('content')

    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-white">

        <!-- Grid background -->
        <div
            class="absolute inset-0 pointer-events-none opacity-70 [background-image:linear-gradient(rgba(37,99,235,0.08)_1px,transparent_1px),linear-gradient(90deg,rgba(37,99,235,0.08)_1px,transparent_1px)] [background-size:44px_44px]">
        </div>
        <div class="absolute inset-0 pointer-events-none bg-gradient-to-b from-white/70 via-white/90 to-white"></div>

        <div class="relative max-w-[1400px] mx-auto px-5 sm:px-6 md:px-12 lg:px-20 pt-12 pb-16 md:pt-18 md:pb-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-10 items-center">

                <!-- LEFT: Text Content -->
                <div class="flex flex-col gap-8 text-center lg:text-left">

                    <!-- Badge -->
                    <div
                        class="animate-fade-up delay-100 inline-flex self-center lg:self-start items-center gap-2 bg-amber-50 border border-amber-200 text-amber-700 text-sm font-semibold px-4 py-2 rounded-full">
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
                    <div class="animate-fade-up delay-400 flex flex-wrap items-center justify-center md:justify-start gap-3">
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
                    <div class="animate-fade-up delay-500 flex flex-wrap gap-6 pt-2 justify-center md:justify-start">
                        <div class="flex flex-col">
                            <span class="text-2xl font-extrabold text-gray-900 mb-2">240+</span>
                            <span class="text-xs text-gray-500 font-normal">Lowongan Tersedia</span>
                        </div>
                        <div class="md:w-px bg-gray-200"></div>
                        <div class="flex flex-col">
                            <span class="text-2xl font-extrabold text-gray-900 mb-2">1,200+</span>
                            <span class="text-xs text-gray-500 font-normal">Mahasiswa Terdaftar</span>
                        </div>
                        <div class="md:w-px bg-gray-200"></div>
                        <div class="flex flex-col">
                            <span class="text-2xl font-extrabold text-gray-900 mb-2">98%</span>
                            <span class="text-xs text-gray-500 font-normal">Kepuasan Pengguna</span>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Visual Cards -->
                <div class="hidden lg:flex relative items-center justify-center min-h-[420px] lg:min-h-[480px]">

                    <!-- Main person card (top right) -->
                    <div
                        class="animate-pop delay-300 card-float absolute top-6 right-7 w-32 h-36 sm:top-0 sm:right-0 sm:w-40 sm:h-44 md:w-48 md:h-52 lg:right-4 rounded-2xl overflow-hidden shadow-xl border-2 border-white">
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
                        class="animate-pop delay-500 card-float-delay absolute bottom-4 left-8 w-28 h-32 sm:bottom-10 sm:left-0 sm:w-36 sm:h-40 md:w-44 md:h-48 lg:left-16 rounded-2xl overflow-hidden shadow-xl border-2 border-white">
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
                        class="animate-pop delay-200 card-float-slow absolute top-2 left-0 sm:top-6 sm:left-4 lg:left-20 bg-white rounded-lg sm:rounded-2xl shadow-lg border border-gray-100 px-3 py-2.5 sm:px-4 sm:py-3 flex items-center gap-3 min-w-[145px] sm:min-w-[160px]">
                        <div class="w-8 h-8 sm:w-9 sm:h-9 bg-purple-100 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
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
                        class="animate-pop delay-400 card-float absolute top-[48%] left-0 sm:left-8 lg:left-4 bg-white rounded-lg sm:rounded-2xl shadow-lg border border-gray-100 px-3 py-2.5 sm:px-4 sm:py-3 flex items-center gap-3 min-w-[140px] sm:min-w-[150px]">
                        <div class="w-8 h-8 sm:w-9 sm:h-9 bg-green-100 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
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
                        class="animate-pop delay-600 card-float-delay hidden sm:block absolute top-[42%] right-0 lg:right-2 bg-white rounded-2xl shadow-lg border border-gray-100 px-4 py-3">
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
                        class="animate-pop delay-700 card-float-slow absolute bottom-1 right-0 sm:bottom-10 lg:right-2 bg-white rounded-lg sm:rounded-2xl shadow-lg border border-gray-100 px-3 py-2.5 sm:px-4 sm:py-3 min-w-[170px] sm:min-w-[190px]">
                        <div class="flex items-center gap-3 mb-2.5">
                            <div class="w-8 h-8 sm:w-9 sm:h-9 bg-blue-600 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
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
    <section class="py-24 bg-white overflow-hidden" aria-label="Perusahaan mitra MAGANGIN">
        <!-- title section -->
        <div class="relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mb-16">
                <h2 class="text-3xl font-semibold text-gray-900 sm:text-4xl">Perusahaan Mitra</h2>
            </div>
        </div>
        <div class="relative flex overflow-x-hidden group">
            @php
                $mitraLogos = [
                    ['src' => 'images/mitras-home/petrokimia.svg', 'alt' => 'Petrokimia Gresik'],
                    ['src' => 'images/mitras-home/utero-indonesia.png', 'alt' => 'Utero Indonesia'],
                    ['src' => 'images/mitras-home/elux.png', 'alt' => 'Elux'],
                    ['src' => 'images/mitras-home/pama.png', 'alt' => 'PAMA'],
                    ['src' => 'images/mitras-home/peruri.png', 'alt' => 'Peruri'],
                ];
            @endphp

            <div
                class="animate-[marquee_28s_linear_infinite] flex whitespace-nowrap items-center group-hover:[animation-play-state:paused]">
                {{-- Set 1 --}}
                @foreach ($mitraLogos as $logo)
                    <div
                        class="mx-8 inline-flex h-40 w-40 items-center justify-center px-5 sm:mx-12">
                        <img src="{{ asset($logo['src']) }}" alt="{{ $logo['alt'] }}"
                            class="max-w-full object-contain grayscale transition duration-200 group-hover:grayscale-0 "
                            loading="lazy">
                    </div>
                @endforeach

                {{-- Set 2 (duplikat untuk seamless loop) --}}
                @foreach ($mitraLogos as $logo)
                    <div
                        class="mx-8 inline-flex h-40 w-40 items-center justify-center  px-5 sm:mx-12">
                        <img src="{{ asset($logo['src']) }}" alt="" aria-hidden="true"
                            class="max-h-12 max-w-full object-contain grayscale transition duration-200 group-hover:grayscale-0 sm:max-h-14"
                            loading="lazy">
                    </div>
                @endforeach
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
    <section id="how-it-works" class="relative overflow-hidden bg-slate-50 py-20 md:py-24">
        <div
            class="absolute inset-0 pointer-events-none opacity-[0.45] [background-image:linear-gradient(#dbeafe_1px,transparent_1px),linear-gradient(90deg,#dbeafe_1px,transparent_1px)] [background-size:32px_32px]">
        </div>
        <div class="absolute inset-0 pointer-events-none bg-gradient-to-b from-slate-50 via-slate-50/95 to-white"></div>

        <div class="relative w-full max-w-7xl mx-auto px-6">
            <div class="grid gap-10 lg:grid-cols-[0.95fr_1.45fr] lg:items-start">
                <div class="animate-fade-up lg:sticky lg:top-24">
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1.5 text-xs font-semibold uppercase tracking-wide text-blue-700 ring-1 ring-blue-100">
                        <i class="ti ti-route text-base"></i>
                        Panduan Alur Magang
                    </span>
                    <h3 class="mt-5 text-3xl font-semibold tracking-tight text-slate-950 md:text-4xl">
                        Mulai magang dalam alur yang jelas dan terukur.
                    </h3>
                    <p class="mt-4 max-w-xl text-base leading-7 text-slate-600">
                        Magangin menyusun proses pendaftaran, verifikasi, dan monitoring magang dalam satu alur digital
                        yang mudah diikuti mahasiswa.
                    </p>

                    <div class="mt-8 rounded-2xl bg-blue-700 p-6 text-white">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm font-medium text-blue-100">Estimasi proses awal</p>
                                <p class="mt-2 text-2xl font-semibold">4 tahap utama</p>
                            </div>
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/15">
                                <i class="ti ti-progress-check text-2xl"></i>
                            </div>
                        </div>
                        <div class="mt-6 grid grid-cols-4 gap-2">
                            <span class="h-2 rounded-full bg-white"></span>
                            <span class="h-2 rounded-full bg-white/80"></span>
                            <span class="h-2 rounded-full bg-white/60"></span>
                            <span class="h-2 rounded-full bg-white/35"></span>
                        </div>
                    </div>
                </div>

                <div class="grid gap-4">
                    @php
                        $howSteps = [
                            [
                                'number' => '01',
                                'icon' => 'ti-login',
                                'title' => 'Login dengan Akun JTI',
                                'body' => 'Masuk ke akun mahasiswa menggunakan kredensial JTI kampus dengan aman.',
                            ],
                            [
                                'number' => '02',
                                'icon' => 'ti-upload',
                                'title' => 'Lengkapi Profil & Dokumen',
                                'body' => 'Isi data akademik, unggah CV, KHS, dan portofolio pendukung.',
                            ],
                            [
                                'number' => '03',
                                'icon' => 'ti-search',
                                'title' => 'Cari & Lamar Posisi Magang',
                                'body' => 'Telusuri lowongan mitra dan ajukan lamaran sesuai minat serta kompetensi.',
                            ],
                            [
                                'number' => '04',
                                'icon' => 'ti-check',
                                'title' => 'Terima Konfirmasi & Mulai Magang',
                                'body' => 'Pantau status penerimaan, pembimbing, mentor, dan periode penempatan.',
                            ],
                        ];
                    @endphp

                    @foreach($howSteps as $index => $step)
                        <div
                            class="animate-fade-up delay-{{ ($index + 2) * 100 }} group grid gap-4 rounded-2xl bg-white/85 p-5 ring-1 ring-slate-200/70 transition hover:bg-white sm:grid-cols-[72px_1fr] sm:p-6">
                            <div class="flex items-center gap-3 sm:block">
                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-700 transition group-hover:bg-blue-700 group-hover:text-white">
                                    <i class="ti {{ $step['icon'] }} text-xl"></i>
                                </div>
                                <span class="text-sm font-semibold text-slate-400 sm:mt-4 sm:block">{{ $step['number'] }}</span>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-slate-950">{{ $step['title'] }}</h4>
                                <p class="mt-2 text-sm leading-6 text-slate-600">{{ $step['body'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Readiness Section --}}
    <section id="readiness-check" class="relative overflow-hidden bg-white py-20 md:py-24">
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-slate-200 to-transparent"></div>

        <div class="relative max-w-7xl mx-auto px-6">
            <div class="grid gap-10 lg:grid-cols-[1fr_1.1fr] lg:items-center">
                <div>
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold uppercase tracking-wide text-emerald-700 ring-1 ring-emerald-100">
                        <i class="ti ti-clipboard-check text-base"></i>
                        Kesiapan Pendaftaran
                    </span>
                    <h3 class="mt-5 text-3xl font-semibold tracking-tight text-slate-950 md:text-4xl">
                        Pastikan profilmu siap sebelum memilih lowongan.
                    </h3>
                    <p class="mt-4 max-w-xl text-base leading-7 text-slate-600">
                        Lamaran hanya dapat diproses ketika data akademik, dokumen wajib, portofolio, dan tanda tangan
                        sudah lengkap. Gunakan checklist ini sebelum mengajukan pendaftaran.
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        @auth
                            @if(auth()->user()->role === 'student')
                                <a href="{{ route('profile.edit') }}"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-medium text-white no-underline transition hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-100">
                                    <i class="ti ti-user-edit text-lg"></i>
                                    Lengkapi Profil
                                </a>
                            @else
                                <a href="#lowongan"
                                    onclick="document.getElementById('lowongan').scrollIntoView({behavior:'smooth'}); return false;"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-medium text-white no-underline transition hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-100">
                                    <i class="ti ti-search text-lg"></i>
                                    Lihat Lowongan
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                                class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-medium text-white no-underline transition hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-100">
                                <i class="ti ti-login text-lg"></i>
                                Masuk untuk Cek Profil
                            </a>
                        @endauth

                       
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:p-5">
                    @php
                        $readinessItems = [
                            [
                                'icon' => 'ti-id',
                                'title' => 'Data Akademik',
                                'body' => 'Nama, NIM, program studi, kelas, angkatan, email, dan nomor HP sudah sesuai.',
                                'tone' => 'bg-blue-50 text-blue-700 ring-blue-100',
                            ],
                            [
                                'icon' => 'ti-file-cv',
                                'title' => 'CV & KHS',
                                'body' => 'Dokumen PDF wajib sudah terunggah agar koordinator dapat melakukan validasi.',
                                'tone' => 'bg-amber-50 text-amber-700 ring-amber-100',
                            ],
                            [
                                'icon' => 'ti-link',
                                'title' => 'Portofolio & Skills',
                                'body' => 'Cantumkan skill utama dan tautan portofolio untuk memperkuat kecocokan posisi.',
                                'tone' => 'bg-violet-50 text-violet-700 ring-violet-100',
                            ],
                            [
                                'icon' => 'ti-signature',
                                'title' => 'Tanda Tangan',
                                'body' => 'Tanda tangan digital diperlukan untuk pengiriman logbook setelah magang berjalan.',
                                'tone' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
                            ],
                        ];
                    @endphp

                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach($readinessItems as $item)
                            <div class="rounded-xl border border-white bg-white p-5 shadow-sm shadow-slate-200/50">
                                <div
                                    class="mb-5 flex h-11 w-11 items-center justify-center rounded-lg ring-1 {{ $item['tone'] }}">
                                    <i class="ti {{ $item['icon'] }} text-xl"></i>
                                </div>
                                <h4 class="text-base font-semibold text-slate-950">{{ $item['title'] }}</h4>
                                <p class="mt-2 text-sm leading-6 text-slate-600">{{ $item['body'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 rounded-xl border border-emerald-100 bg-emerald-50 px-5 py-4">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-emerald-700">
                                <i class="ti ti-info-circle text-lg"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-emerald-900">Prioritas sebelum apply</p>
                                <p class="mt-1 text-sm leading-6 text-emerald-800">
                                    Lengkapi CV, KHS, skills, dan portofolio terlebih dahulu agar tombol pendaftaran dapat
                                    digunakan tanpa hambatan.
                                </p>
                            </div>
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
                    id="home-filter-form"
                    class="flex flex-col sm:flex-row gap-3 bg-[#F3F4F4] border border-gray-200 rounded-lg p-3">

                    {{-- Preserve other query params --}}
                    @if(request('address'))
                        <input type="hidden" name="address" value="{{ request('address') }}">
                    @endif
                    @if(request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif

                    {{-- Search Input --}}
                    <div class="flex items-center gap-2 flex-1 bg-white rounded-md px-4 py-2.5 border border-gray-200 focus-within:border-blue-400 transition-all">
                        <i class="ti ti-search text-gray-500 text-lg"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari posisi, atau perusahaan..."
                            class="flex-1 text-sm text-slate-700 placeholder-slate-400 bg-transparent outline-none" />
                        @if(request('search'))
                            <a href="{{ route('home', request()->except('search', 'page')) }}#lowongan"
                               class="text-gray-400 hover:text-gray-600 transition-colors no-underline">✕</a>
                        @endif
                    </div>

                    {{-- Search Button --}}
                    <button type="submit"
                        class="flex items-center justify-center px-5 py-2.5 bg-blue-700 text-white text-sm font-medium rounded-md hover:bg-blue-800 transition duration-200 active:scale-95">
                        <i class="ti ti-search text-white text-lg"></i>
                        <span class="ml-2">Cari</span>
                    </button>
                </form>

                {{-- Filter Panel --}}
                <form method="GET" action="{{ route('home') }}#lowongan" id="home-filter-advanced">
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif

                    <div class="mt-2 bg-[#F3F4F4] border border-gray-200 rounded-lg p-4">
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">

                            {{-- Filter: Lokasi (Provinsi dari API) --}}
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1.5">Lokasi</label>
                                <select name="address"
                                    onchange="document.getElementById('home-filter-advanced').submit()"
                                    class="w-full bg-white border border-gray-200 rounded-md px-3 py-2 text-sm text-slate-600 outline-none focus:border-blue-400 transition-colors cursor-pointer">
                                    <option value="">Semua Lokasi</option>
                                    @foreach ($provinces as $prov)
                                        <option value="{{ $prov }}" {{ request('address') === $prov ? 'selected' : '' }}>
                                            {{ $prov }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Filter: Status --}}
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1.5">Status</label>
                                <select name="status"
                                    onchange="document.getElementById('home-filter-advanced').submit()"
                                    class="w-full bg-white border border-gray-200 rounded-md px-3 py-2 text-sm text-slate-600 outline-none focus:border-blue-400 transition-colors cursor-pointer">
                                    <option value="">Semua Status</option>
                                    <option value="buka" {{ request('status') === 'buka' ? 'selected' : '' }}>Buka</option>
                                    <option value="tutup" {{ request('status') === 'tutup' ? 'selected' : '' }}>Tutup</option>
                                </select>
                            </div>

                        </div>
                        <div class="flex justify-end gap-2 mt-3 pt-3 border-t border-gray-200">
                            <a href="{{ route('home') }}#lowongan"
                               class="text-sm text-gray-500 hover:text-slate-700 px-3 py-2 rounded-md transition no-underline">
                                Reset Filter
                            </a>
                        </div>
                    </div>
                </form>

                {{-- Active filter tags --}}
                @if(request('search') || request('location') || request('status'))
                    <div class="flex flex-wrap items-center gap-2 mt-3 text-sm text-gray-500">
                        <i class="ti ti-filter text-blue-500"></i>
                        <span>Filter aktif:</span>

                        @if(request('search'))
                            <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 border border-blue-200 px-2.5 py-1 rounded-full text-xs font-medium">
                                "{{ request('search') }}"
                                <a href="{{ route('home', request()->except('search', 'page')) }}#lowongan"
                                   class="hover:text-blue-900 no-underline">✕</a>
                            </span>
                        @endif

                        @if(request('location'))
                            <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 border border-blue-200 px-2.5 py-1 rounded-full text-xs font-medium">
                                📍 {{ request('location') }}
                                <a href="{{ route('home', request()->except('location', 'page')) }}#lowongan"
                                   class="hover:text-blue-900 no-underline">✕</a>
                            </span>
                        @endif

                        @if(request('status'))
                            <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 border border-blue-200 px-2.5 py-1 rounded-full text-xs font-medium">
                                Status: {{ request('status') === 'buka' ? 'Buka' : 'Tutup' }}
                                <a href="{{ route('home', request()->except('status', 'page')) }}#lowongan"
                                   class="hover:text-blue-900 no-underline">✕</a>
                            </span>
                        @endif
                    </div>
                @endif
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
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 overflow-hidden">
                                @if($vacancy->mitra?->logo)
                                    <img src="{{ asset('storage/' . $vacancy->mitra->logo) }}" alt="{{ $vacancy->mitra->name }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <span class="text-blue-700 font-semibold text-sm flex items-center justify-center w-full h-full">
                                        {{ strtoupper(substr($vacancy->mitra?->name ?? $vacancy->company_name ?? '??', 0, 2)) }}
                                    </span>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                @php
                                    $positions = $vacancy->position ?? [];
                                    $firstPos  = count($positions) > 0
                                        ? (is_array($positions[0]) ? ($positions[0]['name'] ?? 'Open Position') : (string) $positions[0])
                                        : 'Open Position';
                                @endphp
                                <p class="text-base font-medium text-gray-900 leading-tight truncate">
                                    {{ $firstPos }}
                                    @if (count($positions) > 1)
                                        <span
                                            class="ml-3.5 inline-flex text-xs md:text-sm text-gray-800 font-medium bg-gray-100 items-center justify-center px-2 py-1 rounded-full">+{{ count($positions) - 1 }}</span>
                                    @endif
                                </p>
                                <p class="text-sm text-gray-500 mt-0.5">{{ $vacancy->mitra?->name ?? $vacancy->company_name ?? '-' }}</p>
                            </div>
                        </div>

                        {{-- Tags: Lokasi, Gaji, Tipe --}}
                        <div class="flex flex-wrap gap-1.5 mb-5">
                            <span
                                class="inline-flex items-center gap-1 text-xs md:text-sm text-slate-500 bg-gray-50 border border-gray-200 px-2.5 py-1 rounded-full">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.242-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                {{ $vacancy->mitra?->address ?? $vacancy->location ?? 'Remote' }}
                            </span>
                            <span class="text-xs md:text-sm text-slate-500 bg-gray-50 border border-gray-200 px-2.5 py-1 rounded-full">
                                Magang
                            </span>
                        </div>

                        {{-- Deskripsi singkat --}}
                        @if($vacancy->description ?? null)
                            <div class="text-gray-500 text-xs md:text-sm text-justify">
                                {!! Str::limit($vacancy->description, 200) !!}
                            </div>
                        @endif

                        {{-- Info buka & kuota --}}
                        <p class="text-xs md:text-sm text-gray-400 mt-5 mb-5">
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
                <a href="{{ route('lowongan.index') }}"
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


    <section id="why-us" class="relative overflow-hidden bg-white py-20 md:py-24">
        <div class="relative max-w-7xl mx-auto px-6">
            <div class="mx-auto mb-12 max-w-3xl text-center">
                <span
                    class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold uppercase tracking-wide text-blue-700 ring-1 ring-blue-100">
                    <i class="ti ti-stars text-base"></i>
                    Keunggulan Platform
                </span>
                <h3 class="mt-5 text-3xl font-semibold tracking-tight text-slate-950 md:text-4xl">
                    Mengapa memilih Magangin?
                </h3>
                <p class="mt-4 text-base leading-7 text-slate-600">
                    Platform ini dirancang untuk kebutuhan akademik: validasi kampus, penempatan mitra, dokumen digital,
                    dan monitoring progres magang dalam satu sistem.
                </p>
            </div>

            <div class="mb-8 grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-slate-50 p-6">
                    <p class="text-3xl font-semibold text-slate-950">4</p>
                    <p class="mt-2 text-sm font-medium text-slate-500">role akses terkelola</p>
                </div>
                <div class="rounded-2xl bg-slate-50 p-6">
                    <p class="text-3xl font-semibold text-slate-950">1</p>
                    <p class="mt-2 text-sm font-medium text-slate-500">alur magang terpadu</p>
                </div>
                <div class="rounded-2xl bg-blue-700 p-6 text-white">
                    <p class="text-3xl font-semibold">24/7</p>
                    <p class="mt-2 text-sm font-medium text-blue-100">akses data magang</p>
                </div>
            </div>

            @php
                $whyItems = [
                    [
                        'icon' => 'ti-shield-check',
                        'label' => 'Aman',
                        'title' => 'Terverifikasi Kampus',
                        'body' => 'Lowongan dan proses magang dikelola dalam ekosistem kampus untuk menjaga kualitas informasi.',
                    ],
                    [
                        'icon' => 'ti-book-2',
                        'label' => 'Akademik',
                        'title' => 'Sesuai Kurikulum',
                        'body' => 'Data mahasiswa, dokumen, dan penempatan mendukung kebutuhan administrasi akademik jurusan.',
                    ],
                    [
                        'icon' => 'ti-file-analytics',
                        'label' => 'Digital',
                        'title' => 'Laporan Magang Digital',
                        'body' => 'Logbook dan dokumen pendukung dapat dikelola secara digital untuk memudahkan monitoring.',
                    ],
                    [
                        'icon' => 'ti-users-group',
                        'label' => 'Support',
                        'title' => 'Mentorship Support',
                        'body' => 'Mahasiswa dapat memantau pembimbing dan mentor yang terhubung dengan penempatan magang.',
                    ],
                ];
            @endphp

            <div class="grid gap-px overflow-hidden rounded-2xl sm:grid-cols-2 lg:grid-cols-4">
                @foreach($whyItems as $index => $item)
                    <div class="animate-fade-up delay-{{ ($index + 1) * 100 }} bg-white p-6 transition hover:bg-slate-50">
                        <div class="mb-8 flex items-center justify-between gap-4">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                                <i class="ti {{ $item['icon'] }} text-xl"></i>
                            </div>
                        </div>
                        <h4 class="text-lg font-semibold text-slate-950">{{ $item['title'] }}</h4>
                        <p class="mt-3 text-sm leading-6 text-slate-600">{{ $item['body'] }}</p>
                    </div>
                @endforeach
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
