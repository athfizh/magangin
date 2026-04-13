@extends('layouts.main')

@section('title', 'MAGANGIN - Sistem Informasi Manajemen Magang')

@push('styles')
    <!-- Styles handled by Vite Tailwind -->
    <style>
        .bg-grid {
            background-color: #f8fafc;
            background-image:
                linear-gradient(to right, #e2e8f0 1px, transparent 1px),
                linear-gradient(to bottom, #e2e8f0 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* ── Diamond floating shapes ── */
        .diamond {
            transform: rotate(45deg);
        }

        /* ── Smooth input focus ── */
        input:focus {
            outline: none;
            box-shadow: none;
            border: none;
        }
    </style>
@endpush

@section('content')

    {{-- ── HERO ── --}}

    <section class="bg-grid">
        
        <div class="relative min-h-screen flex flex-col items-center overflow-hidden px-4">
            {{-- ─── Floating Diamond / Star Shapes (Background) ─── --}}

            {{-- Diamond 1 – top left --}}
            <div
                class="diamond absolute top-16 left-8 w-6 h-6 bg-blue-100 border border-blue-200 rounded-sm opacity-70 animate-float-slow hidden sm:block">
            </div>

            {{-- Diamond 2 – top right --}}
            <div
                class="diamond absolute top-24 right-16 w-10 h-10 bg-blue-50 border border-blue-200 rounded-sm opacity-50 animate-float-med hidden sm:block">
            </div>

            {{-- Diamond 3 – mid left --}}
            <div
                class="diamond absolute top-1/3 left-12 w-5 h-5 bg-slate-200 border border-slate-300 rounded-sm opacity-60 animate-float-fast hidden md:block">
            </div>

            {{-- Diamond 4 – mid right --}}
            <div
                class="diamond absolute top-1/2 right-10 w-8 h-8 bg-blue-100 border border-blue-200 rounded-sm opacity-40 animate-float-slow hidden md:block">
            </div>

            {{-- Diamond 5 – bottom left corner --}}
            <div
                class="diamond absolute bottom-40 left-20 w-4 h-4 bg-slate-100 border border-slate-300 rounded-sm opacity-70 animate-float-med hidden lg:block">
            </div>

            {{-- ═══════════════════════════════════════════════════════ --}}
            {{-- SECTION 1 – TOP TEXT & SEARCH --}}
            {{-- ═══════════════════════════════════════════════════════ --}}

            <div class="flex flex-col items-center text-center pt-20 w-full z-10">


                {{-- ── H1 Headline ── --}}
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-normal leading-tight mt-6 max-w-4xl text-slate-800">
                    Platform
                    <span class="text-blue-600">Magang Terbaik</span>
                    untuk Mahasiswa JTI.

                </h1>


                {{-- ── Sub-headline ── --}}
                <p class="text-lg text-gray-500 mt-4 max-w-2xl leading-relaxed">
                    Magangin adalah platform yang membantu mahasiswa Jurusan Teknologi Informasi menemukan dan mengelola
                    peluang magang dengan mudah, cepat, dan terarah
                </p>

                <div class="mt-10 flex flex-col sm:flex-row items-center gap-4">

                    @auth
                        @php
                            $role = auth()->user()->role;
                            $url = match ($role) {
                                'admin' => '/admin',
                                'supervisor' => '/dosen',
                                'intern_coordinator' => '/koordinator',
                                default => '/profile',
                            };
                            $label = $role === 'student' ? 'Lihat Profil' : 'Buka Dashboard';
                        @endphp
                        <!-- <a href="{{ $url }}" class="btn-hero-primary">{{ $label }} →</a> -->

                        <a href="{{ $url }}"
                            class="inline-flex items-center gap-3 px-4 py-4 bg-blue-700 text-white text-sm font-normal rounded-xl shadow-lg hover:shadow-blue-300 hover:shadow-xl hover:scale-105 transition-all duration-300 active:scale-95">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            {{ $label }}
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center gap-3 px-4 py-4 bg-blue-700 text-white text-sm font-normal rounded-xl shadow-lg hover:shadow-blue-300 hover:shadow-xl hover:scale-105 transition-all duration-300 active:scale-95">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Masuk ke Dashboard
                        </a>
                    @endauth
                </div>

                {{-- ── Trust Indicators ── --}}
                <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 mt-6 text-sm text-gray-400">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        Gratis untuk mahasiswa
                    </span>
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        Tanpa biaya pendaftaran
                    </span>
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        Proses cepat & mudah
                    </span>
                </div>

            </div>{{-- /top content --}}


            {{-- ═══════════════════════════════════════════════════════ --}}
            {{-- SECTION 2 – BOTTOM VISUAL (IMAGE + CARDS) --}}
            {{-- ═══════════════════════════════════════════════════════ --}}

            <div class="relative mt-16 w-full max-w-6xl flex justify-center items-end min-h-96 z-10">

                {{-- ── Blue Rectangle Backdrop ── --}}
                <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-3/4 h-64 bg-blue-600 rounded-t-3xl z-0">
                </div>

                {{-- ── Hero Image (3 Professionals) ── --}}
                <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=900&q=80&auto=format&fit=crop"
                    alt="Three professional people — team photo"
                    class="relative z-10 object-cover object-top h-72 sm:h-80 md:h-96 w-full max-w-2xl rounded-t-3xl shadow-2xl" />

                {{-- ══════════════ FLOATING STAT CARDS ══════════════ --}}

                {{-- ── Card 1 – Top Left: 2x Faster ── --}}
                <div
                    class="absolute left-0 top-1/4 -translate-y-1/2 hidden md:flex bg-white rounded-xl shadow-xl border border-gray-100 p-4 items-center gap-4 z-20 min-w-[180px]">
                    {{-- Icon Box --}}
                    <div
                        class="shrink-0 w-11 h-11 rounded-xl bg-blue-100
                                                                                                                                                    flex items-center justify-center">
                        <i data-lucide="zap" class="w-5 h-5 text-blue-600"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 text-base leading-tight">2x Lebih Cepat</h4>
                        <p class="text-xs text-gray-500 mt-0.5 leading-snug">Proses Pencarian Lowongan</p>
                    </div>
                </div>

                {{-- ── Card 2 – Bottom Left: 1,500+ ── --}}
                <div
                    class="absolute left-10 bottom-10 hidden md:flex bg-white rounded-xl shadow-xl border border-gray-100 p-4 items-center gap-4 z-20 min-w-[190px]">
                    {{-- Icon Circle --}}
                    <div class="shrink-0 w-11 h-11 rounded-full bg-blue-600 flex items-center justify-center">
                        <i data-lucide="search" class="w-5 h-5 text-white"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 text-base leading-tight">1,500+</h4>
                        <p class="text-xs text-gray-500 mt-0.5 leading-snug">Lowongan Tersedia</p>
                    </div>
                </div>

                {{-- ── Card 3 – Top Right: 10,000+ ── --}}
                <div
                    class="absolute right-0 top-1/3 -translate-y-1/2 hidden md:flex bg-white rounded-xl shadow-xl border border-gray-100 p-4 items-center gap-4 z-20 min-w-[200px]">
                    {{-- Icon Box --}}
                    <div class="shrink-0 w-11 h-11 rounded-xl bg-amber-100 flex items-center justify-center">
                        <i data-lucide="building-2" class="w-5 h-5 text-amber-600"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 text-base leading-tight">10,000+</h4>
                        <p class="text-xs text-gray-500 mt-0.5 leading-snug max-w-[130px]">
                            Perusahaan Terdaftar
                        </p>
                    </div>
                </div>

                {{-- ── Card 4 – Bottom Right: 250,000+ ── --}}
                <div
                    class="absolute right-10 bottom-5 hidden md:flex bg-white rounded-xl shadow-xl border border-gray-100 p-4 items-center gap-4 z-20 min-w-[200px]">
                    {{-- Icon Circle --}}
                    <div class="shrink-0 w-11 h-11 rounded-full bg-blue-600 flex items-center justify-center">
                        <i data-lucide="trending-up" class="w-5 h-5 text-white"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 text-base leading-tight">1,000+</h4>
                        <p class="text-xs text-gray-500 mt-0.5 leading-snug">Pengunjung</p>
                    </div>
                </div>

            </div>


            {{-- ── Mobile Stat Cards (stacked below image on small screens) ── --}}
            <div class="grid grid-cols-2 gap-3 mt-8 w-full max-w-sm px-4 md:hidden z-10">

                <div class="bg-white rounded-xl shadow-md border border-gray-100 p-3 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center shrink-0">
                        <i data-lucide="zap" class="w-4 h-4 text-blue-600"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 text-sm">2x Lebih Cepat</h4>
                        <p class="text-[10px] text-gray-500">Proses Pencarian</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md border border-gray-100 p-3 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-blue-600 flex items-center justify-center shrink-0">
                        <i data-lucide="search" class="w-4 h-4 text-white"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 text-sm">1,500+</h4>
                        <p class="text-[10px] text-gray-500">Lowongan Tersedia</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md border border-gray-100 p-3 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center shrink-0">
                        <i data-lucide="building-2" class="w-4 h-4 text-amber-600"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 text-sm">10,000+</h4>
                        <p class="text-[10px] text-gray-500">Perusahaan Terdaftar</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md border border-gray-100 p-3 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-blue-600 flex items-center justify-center shrink-0">
                        <i data-lucide="trending-up" class="w-4 h-4 text-white"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 text-sm">1,000+</h4>
                        <p class="text-[10px] text-gray-500">Pengunjung</p>
                    </div>
                </div>

            </div>

        </div>
    </section>


    {{-- ── COMPANY STRIP ── --}}
    <section class="border-t border-gray-200 py-20 bg-white overflow-hidden" aria-label="Perusahaan mitra MAGANGIN">
        <div class="relative flex overflow-x-hidden group">
            <div
                class="animate-[marquee_30s_linear_infinite] flex whitespace-nowrap items-center group-hover:[animation-play-state:paused]">
                {{-- Set 1 --}}
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Telkom Indonesia<span
                        class="w-1.5 h-1.5 bg-blue-500 rounded-full ml-2"></span></span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Gojek<span
                        class="w-1.5 h-1.5 bg-green-500 rounded-full ml-2"></span></span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Tokopedia<span
                        class="w-1.5 h-1.5 bg-green-600 rounded-full ml-2"></span></span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Bukalapak<span
                        class="w-1.5 h-1.5 bg-red-500 rounded-full ml-2"></span></span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Bank BRI<span
                        class="w-1.5 h-1.5 bg-blue-700 rounded-full ml-2"></span></span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Pertamina<span
                        class="w-1.5 h-1.5 bg-red-600 rounded-full ml-2"></span></span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Shopee ID<span
                        class="w-1.5 h-1.5 bg-orange-500 rounded-full ml-2"></span></span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Traveloka<span
                        class="w-1.5 h-1.5 bg-blue-400 rounded-full ml-2"></span></span>
                {{-- Set 2 (duplikat untuk seamless loop) --}}
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Telkom Indonesia<span
                        class="w-1.5 h-1.5 bg-blue-500 rounded-full ml-2"></span></span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Gojek<span
                        class="w-1.5 h-1.5 bg-green-500 rounded-full ml-2"></span></span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Tokopedia<span
                        class="w-1.5 h-1.5 bg-green-600 rounded-full ml-2"></span></span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Bukalapak<span
                        class="w-1.5 h-1.5 bg-red-500 rounded-full ml-2"></span></span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Bank BRI<span
                        class="w-1.5 h-1.5 bg-blue-700 rounded-full ml-2"></span></span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Pertamina<span
                        class="w-1.5 h-1.5 bg-red-600 rounded-full ml-2"></span></span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Shopee ID<span
                        class="w-1.5 h-1.5 bg-orange-500 rounded-full ml-2"></span></span>
                <span class="inline-flex items-center text-xl font-normal text-gray-700 mx-16">Traveloka<span
                        class="w-1.5 h-1.5 bg-blue-400 rounded-full ml-2"></span></span>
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


    {{-- ── LOWONGAN ── --}}
    <section id="lowongan" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">

            {{-- Section Header --}}
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl  font-medium text-slate-900 mb-3">
                    Lowongan Terbaru
                </h2>
            </div>

            {{-- Search Bar --}}
            <div class="mx-auto mb-12">
                <div class="flex flex-col sm:flex-row gap-3 bg-slate-100 border border-slate-200 rounded-lg p-4">
                    <div class="flex items-center gap-2 flex-1 bg-white rounded-lg px-4 py-2 border border-slate-200">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" placeholder="Cari posisi, skill, atau perusahaan..."
                            class="flex-1 text-sm text-slate-700 placeholder-slate-400 bg-transparent outline-none" />
                    </div>
                    <select
                        class="sm:w-40 bg-white rounded-lg px-3 py-2 border border-slate-200 text-sm text-slate-600 outline-none">
                        <option>Semua Tipe</option>
                        <option>Full-time</option>
                        <option>Part-time</option>
                        <option>Remote</option>
                        <option>Freelance</option>
                    </select>
                    <button
                        class="px-6 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition duration-300 shadow-md hover:shadow-lg hover:scale-105 active:scale-95">
                        Cari
                    </button>
                </div>
            </div>

            {{-- Job Cards Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                {{-- Job Card 1 --}}
                <article
                    class="group bg-white border border-slate-100 rounded-xl p-6 shadow hover:shadow-lg hover:scale-[1.02] hover:-translate-y-1 transition duration-300 flex flex-col gap-4 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-blue-50 rounded-bl-full -z-0 opacity-50"></div>
                    <div class="flex items-start justify-between relative z-10">
                        <div class="w-11 h-11 rounded-lg bg-blue-100 flex items-center justify-center shrink-0">
                            <span class="text-blue-800 font-extrabold text-sm">G</span>
                        </div>
                        <span
                            class="text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100 px-2.5 py-1 rounded-full">Full-time</span>
                    </div>
                    <div class="relative z-10">
                        <h3
                            class="font-bold text-blue-900 text-base mb-1 group-hover:text-blue-600 transition duration-200">
                            Senior Frontend Developer</h3>
                        <p class="text-slate-500 text-sm mb-3">Gojek · Jakarta Selatan</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-md">React.js</span>
                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-md">TypeScript</span>
                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-md">Next.js</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between mt-auto relative z-10 pt-3 border-t border-slate-100">
                        <span class="text-sm font-semibold text-slate-700">Rp 18 – 28 jt/bln</span>
                        <button variant="primary">Lamar</button>
                    </div>
                </article>

                {{-- Job Card 2 --}}
                <article
                    class="group bg-white border border-slate-100 rounded-xl p-6 shadow hover:shadow-lg hover:scale-[1.02] hover:-translate-y-1 transition duration-300 flex flex-col gap-4 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-blue-50 rounded-bl-full -z-0 opacity-50"></div>
                    <div class="flex items-start justify-between relative z-10">
                        <div class="w-11 h-11 rounded-lg bg-blue-100 flex items-center justify-center shrink-0">
                            <span class="text-blue-800 font-extrabold text-sm">T</span>
                        </div>
                        <span
                            class="text-xs font-medium bg-green-50 text-green-700 border border-green-100 px-2.5 py-1 rounded-full">Remote</span>
                    </div>
                    <div class="relative z-10">
                        <h3
                            class="font-bold text-blue-900 text-base mb-1 group-hover:text-blue-600 transition duration-200">
                            Product Manager</h3>
                        <p class="text-slate-500 text-sm mb-3">Traveloka · Remote Indonesia</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-md">Product</span>
                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-md">Agile</span>
                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-md">OKR</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between mt-auto relative z-10 pt-3 border-t border-slate-100">
                        <span class="text-sm font-semibold text-slate-700">Rp 22 – 35 jt/bln</span>
                        <button variant="primary">Lamar</button>
                    </div>
                </article>

                {{-- Job Card 3 --}}
                <article
                    class="group bg-white border border-slate-100 rounded-xl p-6 shadow hover:shadow-lg hover:scale-[1.02] hover:-translate-y-1 transition duration-300 flex flex-col gap-4 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-blue-50 rounded-bl-full -z-0 opacity-50"></div>
                    <div class="flex items-start justify-between relative z-10">
                        <div class="w-11 h-11 rounded-lg bg-blue-100 flex items-center justify-center shrink-0">
                            <span class="text-blue-800 font-extrabold text-sm">S</span>
                        </div>
                        <span
                            class="text-xs font-medium bg-purple-50 text-purple-700 border border-purple-100 px-2.5 py-1 rounded-full">Hybrid</span>
                    </div>
                    <div class="relative z-10">
                        <h3
                            class="font-bold text-blue-900 text-base mb-1 group-hover:text-blue-600 transition duration-200">
                            UI/UX Designer</h3>
                        <p class="text-slate-500 text-sm mb-3">Shopee · Jakarta Pusat</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-md">Figma</span>
                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-md">Prototyping</span>
                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-md">Research</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between mt-auto relative z-10 pt-3 border-t border-slate-100">
                        <span class="text-sm font-semibold text-slate-700">Rp 14 – 22 jt/bln</span>
                        <button variant="primary">Lamar</button>
                    </div>
                </article>

                {{-- Job Card 4 --}}
                <article
                    class="group bg-white border border-slate-100 rounded-xl p-6 shadow hover:shadow-lg hover:scale-[1.02] hover:-translate-y-1 transition duration-300 flex flex-col gap-4 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-blue-50 rounded-bl-full -z-0 opacity-50"></div>
                    <div class="flex items-start justify-between relative z-10">
                        <div class="w-11 h-11 rounded-lg bg-blue-100 flex items-center justify-center shrink-0">
                            <span class="text-blue-800 font-extrabold text-sm">B</span>
                        </div>
                        <span
                            class="text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100 px-2.5 py-1 rounded-full">Full-time</span>
                    </div>
                    <div class="relative z-10">
                        <h3
                            class="font-bold text-blue-900 text-base mb-1 group-hover:text-blue-600 transition duration-200">
                            Backend Engineer (Laravel)</h3>
                        <p class="text-slate-500 text-sm mb-3">BCA Digital · BSD City</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-md">Laravel</span>
                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-md">MySQL</span>
                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-md">Redis</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between mt-auto relative z-10 pt-3 border-t border-slate-100">
                        <span class="text-sm font-semibold text-slate-700">Rp 15 – 25 jt/bln</span>
                        <button variant="primary">Lamar</button>
                    </div>
                </article>

                {{-- Job Card 5 --}}
                <article
                    class="group bg-white border border-slate-100 rounded-xl p-6 shadow hover:shadow-lg hover:scale-[1.02] hover:-translate-y-1 transition duration-300 flex flex-col gap-4 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-blue-50 rounded-bl-full -z-0 opacity-50"></div>
                    <div class="flex items-start justify-between relative z-10">
                        <div class="w-11 h-11 rounded-lg bg-blue-100 flex items-center justify-center shrink-0">
                            <span class="text-blue-800 font-extrabold text-sm">O</span>
                        </div>
                        <span
                            class="text-xs font-medium bg-orange-50 text-orange-700 border border-orange-100 px-2.5 py-1 rounded-full">Part-time</span>
                    </div>
                    <div class="relative z-10">
                        <h3
                            class="font-bold text-blue-900 text-base mb-1 group-hover:text-blue-600 transition duration-200">
                            Data Analyst</h3>
                        <p class="text-slate-500 text-sm mb-3">OVO · Yogyakarta</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-md">Python</span>
                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-md">Tableau</span>
                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-md">SQL</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between mt-auto relative z-10 pt-3 border-t border-slate-100">
                        <span class="text-sm font-semibold text-slate-700">Rp 8 – 13 jt/bln</span>
                        <button variant="primary">Lamar</button>
                    </div>
                </article>

                {{-- Job Card 6 --}}
                <article
                    class="group bg-white border border-slate-100 rounded-xl p-6 shadow hover:shadow-lg hover:scale-[1.02] hover:-translate-y-1 transition duration-300 flex flex-col gap-4 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-blue-50 rounded-bl-full -z-0 opacity-50"></div>
                    <div class="flex items-start justify-between relative z-10">
                        <div class="w-11 h-11 rounded-lg bg-blue-100 flex items-center justify-center shrink-0">
                            <span class="text-blue-800 font-extrabold text-sm">K</span>
                        </div>
                        <span
                            class="text-xs font-medium bg-green-50 text-green-700 border border-green-100 px-2.5 py-1 rounded-full">Remote</span>
                    </div>
                    <div class="relative z-10">
                        <h3
                            class="font-bold text-blue-900 text-base mb-1 group-hover:text-blue-600 transition duration-200">
                            DevOps Engineer</h3>
                        <p class="text-slate-500 text-sm mb-3">Kreditku · Remote</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-md">Docker</span>
                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-md">Kubernetes</span>
                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-md">AWS</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between mt-auto relative z-10 pt-3 border-t border-slate-100">
                        <span class="text-sm font-semibold text-slate-700">Rp 20 – 32 jt/bln</span>
                        <button variant="primary">Lamar</button>
                    </div>
                </article>

            </div>

            {{-- View All --}}
            <div class="text-center mt-12">
                <a href="#"
                    class="inline-flex items-center gap-2 px-8 py-3 rounded-xl border-2 border-blue-800 text-blue-800 font-semibold text-sm hover:bg-blue-800 hover:text-white transition duration-300 hover:scale-105 active:scale-95">
                    Lihat Semua Lowongan
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    {{-- ── JS: Tab Filter ── --}}
    @push('scripts')

        <script>
            lucide.createIcons();
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.tab-btn').forEach(b => {
                        b.classList.remove('active');
                        b.setAttribute('aria-pressed', 'false');
                    });
                    btn.classList.add('active');
                    btn.setAttribute('aria-pressed', 'true');
                });
            });
        </script>
    @endpush

@endsection