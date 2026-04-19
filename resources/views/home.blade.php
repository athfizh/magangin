@extends('layouts.main')

@section('title', 'MAGANGIN - Sistem Informasi Manajemen Magang')

@push('styles')
    <!-- Styles handled by Vite Tailwind -->
    <style>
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
                class="diamond absolute top-16 left-8 w-10 h-10 bg-blue-100 border border-blue-200 rounded-sm opacity-70 animate-float-slow hidden sm:block">
            </div>

            {{-- Diamond 2 – top right --}}
            <div
                class="diamond absolute top-24 right-16 w-10 h-10 bg-blue-50 border border-blue-200 rounded-sm opacity-50 animate-float-med hidden sm:block">
            </div>

            {{-- Diamond 3 – mid left --}}
            <div
                class="diamond absolute top-1/3 left-20 w-12 h-12 bg-slate-200 border border-slate-300 rounded-sm opacity-60 animate-float-fast hidden md:block">
            </div>

            {{-- Diamond 4 – mid right --}}
            <div
                class="diamond absolute top-1/2 right-10 w-14 h-14 bg-blue-100 border border-blue-200 rounded-sm opacity-40 animate-float-slow hidden md:block">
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
                <h2 class="text-3xl font-medium leading-tight mt-6 max-w-4xl text-slate-700">
                    Hi, Mahasiswa JTI 👋🏻.
                </h2>

                <h2 class="text-4xl md:text-5xl lg:text-6xl font-medium leading-tight mt-6 max-w-5xl text-slate-800">
                    Connecting you to top internships with JTI partners.
                </h2>

                {{-- ── Sub-headline ── --}}
                <p class="text-lg font-light text-gray-400 mt-7 max-w-2xl leading-relaxed">
                    Magangin adalah platform yang membantu mahasiswa Jurusan Teknologi Informasi menemukan dan mengelola
                    kesempatan magang dengan mudah, dan terarah.
                </p>

                <div class="mt-8 flex flex-col sm:flex-row items-center gap-4">

                    @auth
                        @php
                            $role = auth()->user()->role;
                            $url = match ($role) {
                                'admin' => '/admin',
                                'supervisor' => '/dosen',
                                'intern_coordinator' => '/koordinator',
                                default => '/profile',
                            };
                            $label = $role === 'student' ? 'Lihat Profil Sekarang' : 'Buka Dashboard Sekarang';
                        @endphp

                        <a href="{{ $url }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-normal text-white
                                                   bg-blue-700 border-2 border-black shadow-[4px_6px_0_#000]
                                                   hover:shadow-[6px_8px_0_#000] hover:-translate-x-0.5 hover:-translate-y-0.5
                                                   active:shadow-[2px_3px_0_#000] active:translate-x-0.5 active:translate-y-0.5
                                                   transition-all duration-150 no-underline">

                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>

                            {{ $label }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-normal text-white
                                                   bg-blue-700 border-2 border-black shadow-[4px_6px_0_#000]
                                                   hover:shadow-[6px_8px_0_#000] hover:-translate-x-0.5 hover:-translate-y-0.5
                                                   active:shadow-[2px_3px_0_#000] active:translate-x-0.5 active:translate-y-0.5
                                                   transition-all duration-150 no-underline">

                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>

                            Masuk ke Dashboard
                        </a>
                    @endauth
                </div>

                {{-- ── Trust Indicators ── --}}
                <div class="flex flex-wrap items-center justify-center gap-x-10 gap-y-2 mt-10 text-sm text-gray-400">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        Tanpa Biaya Pendaftaran
                    </span>
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        Proses Mudah & Cepat
                    </span>
                </div>

            </div>{{-- /top content --}}


            {{-- ═══════════════════════════════════════════════════════ --}}
            {{-- SECTION 2 – BOTTOM VISUAL (IMAGE + CARDS) --}}
            {{-- ═══════════════════════════════════════════════════════ --}}

            <div class="relative mt-20 w-full max-w-6xl flex justify-center items-end min-h-96 z-10">

                {{-- ── Blue Rectangle Backdrop ── --}}
                <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-3/4 h-72 bg-blue-700 rounded-t-3xl z-0">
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
                    <div class="shrink-0 w-11 h-11 rounded-full bg-blue-700 flex items-center justify-center">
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
                    <div class="shrink-0 w-11 h-11 rounded-full bg-blue-700 flex items-center justify-center">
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
                    <div class="w-9 h-9 rounded-full bg-blue-700 flex items-center justify-center shrink-0">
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
                    <div class="w-9 h-9 rounded-full bg-blue-700 flex items-center justify-center shrink-0">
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
            <div class="mb-10 text-center space-y-5">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-medium text-slate-900 mb-2 leading-snug">
                    Lowongan
                    <span class="relative inline-block">
                        <span class="relative z-10">Magang</span>
                        <span class="absolute inset-x-0 bottom-1 h-4 bg-blue-400 rounded-full -rotate-1"></span>
                    </span>
                </h2>

                <p class="text-lg font-light text-gray-500  max-w-xl mx-auto">
                    Temukan peluang magang yang cocok dengan skill kamu — siapa tahu ini awal dari karier impianmu.
                </p>
            </div>

            {{-- Search + Filter Bar --}}
            <div class="my-10">
                <form method="GET" action="{{ route('home') }}#lowongan"
                    class="flex flex-col sm:flex-row gap-3 bg-[#F3F4F4] border border-gray-200 rounded-lg p-3">

                    {{-- Search Input --}}
                    <div class="flex items-center gap-2 flex-1 bg-white rounded-md px-4 py-2.5 border border-gray-200">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari posisi, atau perusahaan..."
                            class="flex-1 text-sm text-slate-700 placeholder-slate-400 bg-transparent outline-none" />
                    </div>

                    {{-- Filter Toggle Button --}}
                    <button type="button" onclick="toggleFilter()" id="filter-toggle-btn"
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 rounded-md text-sm text-slate-600 hover:border-blue-400 hover:text-blue-600 transition duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z" />
                        </svg>
                        Filter
                        <svg id="filter-chevron" class="w-3.5 h-3.5 transition-transform duration-200" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    {{-- Search Button --}}
                    <button type="submit"
                        class="px-6 py-2.5 bg-blue-700 text-white text-sm font-medium rounded-md hover:bg-blue-800 transition duration-200 active:scale-95">
                        Cari
                    </button>
                </form>

                {{-- Filter Panel (collapsed by default) --}}
                <div id="filter-panel" class="hidden mt-2 bg-[#F3F4F4] border border-gray-200 rounded-lg p-4">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1.5">Tipe Pekerjaan</label>
                            <select
                                class="w-full bg-white border border-gray-200 rounded-md px-3 py-2 text-sm text-slate-600 outline-none">
                                <option>Semua Tipe</option>
                                <option>Full-time</option>
                                <option>Part-time</option>
                                <option>Remote</option>
                                <option>Freelance</option>
                                <option>Hybrid</option>
                            </select>
                        </div>
                        <div>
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
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1.5">Bidang</label>
                            <select
                                class="w-full bg-white border border-gray-200 rounded-md px-3 py-2 text-sm text-slate-600 outline-none">
                                <option>Semua Bidang</option>
                                <option>Teknologi</option>
                                <option>Desain</option>
                                <option>Keuangan</option>
                                <option>Pemasaran</option>
                            </select>
                        </div>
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
                        <button class="text-xs text-slate-500 hover:text-slate-700 px-3 py-1.5 rounded transition">Reset
                            Filter</button>
                        <button
                            class="text-xs bg-blue-700 text-white px-4 py-1.5 rounded hover:bg-blue-800 transition">Terapkan</button>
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
                        class="group bg-gray-50 border border-gray-200 rounded-xl p-5 hover:border-blue-300 transition duration-200 flex flex-col gap-4">

                        {{-- Header: Nama Perusahaan + Status Badge --}}
                        <div class="flex flex-wrap items-start justify-between">
                            <div>
                                <p class="text-sm text-slate-900 font-normal mb-2 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.242-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    {{ $vacancy->company_name }} &mdash; {{ $vacancy->location ?? 'Tidak menyebut lokasi' }}
                                </p>
                                <h3
                                    class="text-base lg:text-lg font-medium text-slate-900 group-hover:text-blue-700 transition duration-150 leading-snug truncate">
                                    {{ count($vacancy->position ?? []) > 0 ? $vacancy->position[0] : 'Open Position' }}
                                    @if (count($vacancy->position ?? []) > 1)
                                        <span class="text-sm text-slate-600 font-normal"> +{{ count($vacancy->position) - 1 }}</span>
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
                                    <form action="{{ route('vacancies.apply', $vacancy) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="inline-flex items-center gap-2 text-sm font-medium text-blue-700 hover:text-white border border-blue-200 hover:bg-blue-700 hover:border-blue-700 px-3 py-1.5 rounded-lg transition duration-200">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            Lamar
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}"
                                    class="inline-flex items-center gap-1.5 text-xs font-medium text-blue-700 hover:text-white border border-blue-200 hover:bg-blue-700 hover:border-blue-700 px-3 py-1.5 rounded-lg transition duration-200">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                    </svg>
                                    Login & Lamar
                                </a>
                            @endauth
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
                <a href="#"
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

    {{-- ── JS: Tab Filter ── --}}
    @push('scripts')

        <script>
            lucide.createIcons();

            function toggleFilter() {
                const panel = document.getElementById('filter-panel');
                const chevron = document.getElementById('filter-chevron');
                const isHidden = panel.classList.contains('hidden');
                panel.classList.toggle('hidden', !isHidden);
                chevron.style.transform = isHidden ? 'rotate(180deg)' : 'rotate(0deg)';
            }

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