@extends('layouts.main')

@section('title', 'Cari Lowongan Magang — MAGANGIN')

@section('content')

    {{-- ── PAGE HEADER ── --}}
    <section class="bg-slate-50 pt-6">
        <div
            class="relative mx-auto max-w-7xl overflow-hidden px-6 py-8">
            <div
                class="absolute inset-0 opacity-[0.42] [background-image:linear-gradient(#dbeafe_1px,transparent_1px),linear-gradient(90deg,#dbeafe_1px,transparent_1px)] [background-size:28px_28px]">
            </div>
            <div class="absolute inset-0 bg-gradient-to-r from-slate-50 via-slate-50/95 to-slate-50/70"></div>

            <div class="relative z-10 grid gap-8 lg:grid-cols-[1fr_360px] lg:items-center">
                <div>
                    <nav class="mb-5 flex items-center gap-2 text-sm" aria-label="Breadcrumb">
                        <a href="{{ route('home') }}"
                            class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1.5 font-medium text-slate-600 ring-1 ring-slate-200 transition hover:text-blue-700 hover:ring-blue-200 no-underline">
                            <i class="ti ti-home text-base"></i>
                            Beranda
                        </a>
                        <span class="text-slate-300">
                            <i class="ti ti-chevron-right text-sm"></i>
                        </span>
                        <span
                            class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1.5 text-sm font-semibold text-blue-700 ring-1 ring-blue-100">
                            Lowongan Magang
                        </span>
                    </nav>

                    <p
                        class="mb-3 inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-slate-600 ring-1 ring-slate-200">
                        Direktori Kesempatan Magang
                    </p>
                    <h1 class="max-w-3xl text-2xl font-semibold tracking-tight text-slate-950 sm:text-3xl lg:text-4xl">
                        Cari lowongan magang yang relevan dengan kompetensi akademik.
                    </h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600 sm:text-base">
                        Telusuri posisi magang dari mitra jurusan, gunakan filter lokasi dan status, lalu bandingkan
                        peluang yang sesuai dengan minat serta kesiapan profil mahasiswa.
                    </p>
                </div>

                <div class="relative hidden min-h-48 overflow-hidden rounded-2xl bg-blue-700 p-5 text-white lg:block">
                    <div
                        class="absolute inset-0 opacity-25 [background-image:linear-gradient(rgba(255,255,255,0.22)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.22)_1px,transparent_1px)] [background-size:22px_22px]">
                    </div>
                    <div class="relative z-10 flex h-full flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/15">
                                <i class="ti ti-search text-2xl"></i>
                            </div>
                            <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold">Filter aktif</span>
                        </div>
                        <div>
                            <p class="text-lg font-semibold">Pencarian terarah</p>
                            <p class="mt-2 text-sm leading-6 text-blue-50">Saring lowongan berdasarkan lokasi, status, dan
                                kata kunci posisi.</p>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-xl bg-white/12 p-3">
                                <p class="text-xs text-blue-100">Lokasi</p>
                                <p class="mt-1 text-sm font-semibold">Provinsi</p>
                            </div>
                            <div class="rounded-xl bg-white/12 p-3">
                                <p class="text-xs text-blue-100">Status</p>
                                <p class="mt-1 text-sm font-semibold">Buka/Tutup</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── SEARCH + FILTER ── --}}
    <section class="py-10 bg-white">
        <div class="max-w-7xl mx-auto px-6">

            <form method="GET" action="{{ route('lowongan.index') }}" id="lowongan-filter-form">

                {{-- Search bar row --}}
                <div class="flex flex-col sm:flex-row gap-3 bg-[#F3F4F4] border border-gray-200 rounded-xl p-3">

                    {{-- Search Input --}}
                    <div class="flex items-center gap-2 flex-1 bg-white rounded-lg px-4 py-2.5 border border-gray-200 focus-within:border-blue-400 focus-within:ring-2 focus-within:ring-blue-50 transition-all">
                        <i class="ti ti-search text-gray-400 text-lg shrink-0"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari posisi, atau perusahaan..."
                            class="flex-1 text-sm text-slate-700 placeholder-slate-400 bg-transparent outline-none" />
                        @if(request('search'))
                            <a href="{{ route('lowongan.index', request()->except('search', 'page')) }}"
                               class="text-gray-400 hover:text-gray-600 transition-colors no-underline">
                                <i class="ti ti-x text-sm"></i>
                            </a>
                        @endif
                    </div>

                    {{-- Search Button --}}
                    <button type="submit"
                        class="flex items-center justify-center gap-2 px-5 py-2.5 bg-blue-700 text-white text-sm font-medium rounded-lg hover:bg-blue-800 transition duration-200 active:scale-95">
                        <i class="ti ti-search text-white text-lg"></i>
                        <span>Cari</span>
                    </button>
                </div>

                {{-- Filter Panel --}}
                <div class="mt-2 bg-[#F3F4F4] border border-gray-200 rounded-xl p-4">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">

                        {{-- Filter: Lokasi (Provinsi dari API) --}}
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1.5">Lokasi</label>
                            <select name="address"
                                onchange="document.getElementById('lowongan-filter-form').submit()"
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
                                onchange="document.getElementById('lowongan-filter-form').submit()"
                                class="w-full bg-white border border-gray-200 rounded-md px-3 py-2 text-sm text-slate-600 outline-none focus:border-blue-400 transition-colors cursor-pointer">
                                <option value="">Semua Status</option>
                                <option value="buka" {{ request('status') === 'buka' ? 'selected' : '' }}>Buka</option>
                                <option value="tutup" {{ request('status') === 'tutup' ? 'selected' : '' }}>Tutup</option>
                            </select>
                        </div>

                    </div>

                    {{-- Filter action buttons --}}
                    <div class="flex justify-end gap-2 mt-3 pt-3 border-t border-gray-200">
                        <a href="{{ route('lowongan.index') }}"
                            class="text-sm text-gray-500 hover:text-slate-700 px-3 py-2 rounded-md transition no-underline">
                            Reset Filter
                        </a>
                        <button type="submit"
                            class="text-sm bg-blue-700 text-white px-4 py-2 rounded-md hover:bg-blue-800 transition">
                            Terapkan
                        </button>
                    </div>
                </div>

            </form>

            {{-- Active filter tags --}}
            @if(request('search') || request('address') || request('status'))
                <div class="flex flex-wrap items-center gap-2 mt-4 text-sm text-gray-500">
                    <i class="ti ti-filter text-blue-500"></i>
                    <span>Menampilkan <strong class="text-gray-800">{{ $vacancies->total() }}</strong> lowongan</span>

                    @if(request('search'))
                        <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 border border-blue-200 px-2.5 py-1 rounded-full text-xs font-medium">
                            "{{ request('search') }}"
                            <a href="{{ route('lowongan.index', request()->except('search', 'page')) }}"
                               class="hover:text-blue-900 no-underline">✕</a>
                        </span>
                    @endif

                    @if(request('address'))
                        <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 border border-blue-200 px-2.5 py-1 rounded-full text-xs font-medium">
                            📍 {{ request('address') }}
                            <a href="{{ route('lowongan.index', request()->except('address', 'page')) }}"
                               class="hover:text-blue-900 no-underline">✕</a>
                        </span>
                    @endif

                    @if(request('status'))
                        <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 border border-blue-200 px-2.5 py-1 rounded-full text-xs font-medium">
                            Status: {{ request('status') === 'buka' ? 'Buka' : 'Tutup' }}
                            <a href="{{ route('lowongan.index', request()->except('status', 'page')) }}"
                               class="hover:text-blue-900 no-underline">✕</a>
                        </span>
                    @endif
                </div>
            @endif

        </div>
    </section>

    {{-- ── JOB CARDS ── --}}
    <section class="pb-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">

            {{-- Session flash --}}
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-start gap-3">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex items-start gap-3">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-sm font-medium">{{ session('error') }}</p>
                </div>
            @endif

            {{-- Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

                @forelse ($vacancies as $vacancy)
                    <article class="bg-white border border-gray-200 rounded-xl p-5 hover:shadow-md transition duration-200 flex flex-col">

                        {{-- Header: Logo + Posisi & Perusahaan --}}
                        <div class="flex items-start gap-3 mb-5">
                            <div class="w-12 h-12 rounded-xl border border-gray-100 bg-gray-50 overflow-hidden flex items-center justify-center shrink-0">
                                @if($vacancy->mitra->logo)
                                    <img src="{{ asset('storage/' . $vacancy->mitra->logo) }}"
                                         alt="{{ $vacancy->mitra->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center">
                                        <span class="text-white font-bold text-sm">
                                            {{ strtoupper(substr($vacancy->mitra->name, 0, 2)) }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-base font-medium text-gray-900 leading-tight truncate">
                                    {{ count($vacancy->position ?? []) > 0 ? $vacancy->position[0] : 'Open Position' }}
                                    @if(count($vacancy->position ?? []) > 1)
                                        <span class="ml-2 inline-flex text-xs md:text-sm text-gray-800 font-medium bg-gray-100 items-center justify-center px-2 py-1 rounded-full">
                                            +{{ count($vacancy->position) - 1 }}
                                        </span>
                                    @endif
                                </p>
                                <p class="text-sm text-gray-500 mt-0.5">{{ $vacancy->mitra->name }}</p>
                            </div>
                        </div>

                        {{-- Tags: Lokasi, Tipe --}}
                        <div class="flex flex-wrap gap-1.5 mb-5">
                            <span class="inline-flex items-center gap-1 text-xs md:text-sm text-slate-500 bg-gray-50 border border-gray-200 px-2.5 py-1 rounded-full">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.242-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ $vacancy->mitra->address ?? 'Remote' }}
                            </span>
                            <span class="text-xs md:text-sm text-slate-500 bg-gray-50 border border-gray-200 px-2.5 py-1 rounded-full">Magang</span>
                        </div>

                        {{-- Deskripsi singkat --}}
                        @if($vacancy->description ?? null)
                            <div class="text-gray-500 text-xs md:text-sm mb-5">
                                {!! Str::limit(strip_tags($vacancy->description), 100) !!}
                            </div>
                        @endif

                        {{-- Info buka & kuota --}}
                        <p class="text-xs md:text-sm text-gray-400 mb-5">
                            <span class="text-gray-600 font-medium">Buka s/d:</span> {{ $vacancy->end_date->format('d M Y') }}
                            &nbsp;&nbsp;
                            <span class="text-gray-600 font-medium">Kuota:</span> {{ $vacancy->quota }}
                        </p>

                        {{-- Footer: Status + Tombol --}}
                        <div class="border-t border-gray-200 pt-3 flex items-center justify-between gap-2 mt-auto">

                            @php $isClosed = now()->gt($vacancy->end_date); @endphp

                            @if($isClosed)
                                <span class="inline-flex items-center gap-1.5 text-sm font-medium text-red-600 bg-red-50 border border-red-200 px-2.5 py-1.5 rounded-lg">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Tutup
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-sm font-medium text-green-700 bg-green-50 border border-green-200 px-2.5 py-1.5 rounded-lg">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Buka
                                </span>
                            @endif

                            <a href="{{ route('vacancies.show', $vacancy) }}"
                                class="inline-flex items-center gap-1.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 px-3 py-1.5 rounded-lg transition duration-200 no-underline">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Lihat Detail
                            </a>
                        </div>
                    </article>

                @empty
                    <div class="col-span-full py-20 flex flex-col items-center justify-center text-center bg-gray-50 border border-gray-100 rounded-2xl">
                        <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mb-5">
                            <i class="ti ti-briefcase-off text-3xl text-gray-400"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-700 mb-1">Tidak ada lowongan ditemukan</h3>
                        <p class="text-sm text-gray-500 mb-5 max-w-xs">
                            @if(request('search'))
                                Coba kata kunci pencarian yang berbeda.
                            @else
                                Belum ada periode magang aktif saat ini. Pantau terus!
                            @endif
                        </p>
                        @if(request('search'))
                            <a href="{{ route('lowongan.index') }}"
                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition-colors no-underline">
                                <i class="ti ti-refresh text-base"></i>
                                Lihat Semua Lowongan
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if($vacancies->hasPages())
                <div class="mt-12 flex justify-center">
                    <div class="flex items-center gap-1">
                        @if($vacancies->onFirstPage())
                            <span class="px-3 py-2 text-sm text-gray-300 border border-gray-200 rounded-lg cursor-not-allowed">
                                <i class="ti ti-chevron-left"></i>
                            </span>
                        @else
                            <a href="{{ $vacancies->previousPageUrl() }}"
                                class="px-3 py-2 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors no-underline">
                                <i class="ti ti-chevron-left"></i>
                            </a>
                        @endif

                        @foreach($vacancies->getUrlRange(1, $vacancies->lastPage()) as $page => $url)
                            @if($page == $vacancies->currentPage())
                                <span class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 border border-blue-600 rounded-lg">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}"
                                    class="px-4 py-2 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors no-underline">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        @if($vacancies->hasMorePages())
                            <a href="{{ $vacancies->nextPageUrl() }}"
                                class="px-3 py-2 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors no-underline">
                                <i class="ti ti-chevron-right"></i>
                            </a>
                        @else
                            <span class="px-3 py-2 text-sm text-gray-300 border border-gray-200 rounded-lg cursor-not-allowed">
                                <i class="ti ti-chevron-right"></i>
                            </span>
                        @endif
                    </div>
                </div>
            @endif

        </div>
    </section>

@endsection
