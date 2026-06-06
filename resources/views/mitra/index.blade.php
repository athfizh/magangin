@extends('layouts.main')

@section('title', 'List Perusahaan Mitra — MAGANGIN')

@section('content')

    {{-- ── HEADER ── --}}
    <section class="bg-slate-50 pt-6">
        <div
            class="relative mx-auto max-w-[1400px] overflow-hidden px-6 py-8 md:px-12 lg:px-20">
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
                            Mitra Perusahaan
                        </span>
                    </nav>

                    <p
                        class="mb-3 inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-slate-600 ring-1 ring-slate-200">
                        Direktori Mitra Industri
                    </p>
                    <h1 class="max-w-3xl text-2xl font-semibold tracking-tight text-slate-950 sm:text-3xl lg:text-4xl">
                        Jelajahi perusahaan mitra resmi untuk referensi magang.
                    </h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600 sm:text-base">
                        Lihat daftar organisasi mitra, identifikasi bidang industri yang relevan, dan gunakan pencarian
                        untuk menemukan perusahaan yang sesuai dengan rencana pengembangan kompetensi.
                    </p>
                </div>

                <div class="relative hidden min-h-48 overflow-hidden rounded-2xl bg-blue-700 p-5 text-white lg:block">
                    <div
                        class="absolute inset-0 opacity-25 [background-image:linear-gradient(rgba(255,255,255,0.22)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.22)_1px,transparent_1px)] [background-size:22px_22px]">
                    </div>
                    <div class="relative z-10 flex h-full flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/15">
                                <i class="ti ti-building-store text-2xl"></i>
                            </div>
                            <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold">Direktori mitra</span>
                        </div>
                        <div>
                            <p class="text-lg font-semibold">Referensi perusahaan</p>
                            <p class="mt-2 text-sm leading-6 text-blue-50">Lihat mitra berdasarkan nama, bidang industri,
                                dan lokasi kerja.</p>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-xl bg-white/12 p-3">
                                <p class="text-xs text-blue-100">Pencarian</p>
                                <p class="mt-1 text-sm font-semibold">Nama mitra</p>
                            </div>
                            <div class="rounded-xl bg-white/12 p-3">
                                <p class="text-xs text-blue-100">Filter</p>
                                <p class="mt-1 text-sm font-semibold">Industri</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── SEARCH & FILTER ── --}}
    <section class="pt-10 sticky top-[68px] z-40">
        <div class="max-w-[1400px] mx-auto px-6 md:px-12 lg:px-20 py-4">
            <form method="GET" action="{{ route('mitra.index') }}" class="flex flex-col sm:flex-row gap-3">

                {{-- Search --}}
                <div class="flex items-center gap-2 flex-1 bg-white rounded-xl px-4 py-2.5 border border-gray-200 focus-within:border-blue-400 focus-within:ring-2 focus-within:ring-blue-50 transition-all">
                    <i class="ti ti-search text-gray-400 text-lg shrink-0"></i>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama perusahaan atau industri..."
                        class="flex-1 text-sm text-gray-700 placeholder-gray-400 bg-transparent outline-none" />
                    @if(request('search'))
                        <a href="{{ route('mitra.index', request()->except('search', 'page')) }}" class="text-gray-400 hover:text-gray-600 transition-colors no-underline">
                            <i class="ti ti-x text-sm"></i>
                        </a>
                    @endif
                </div>

                {{-- Industry Filter --}}
                <div class="relative">
                    <select name="industry"
                        onchange="this.form.submit()"
                        class="appearance-none bg-white border border-gray-200 rounded-xl px-4 py-2.5 pr-9 text-sm text-gray-600 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-50 transition-all cursor-pointer min-w-[180px]">
                        <option value="">Semua Industri</option>
                        @foreach($industries as $ind)
                            <option value="{{ $ind }}" {{ request('industry') === $ind ? 'selected' : '' }}>
                                {{ $ind }}
                            </option>
                        @endforeach
                    </select>
                    <i class="ti ti-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
                </div>

                {{-- Search button --}}
                <button type="submit"
                    class="flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition-colors duration-200">
                    <i class="ti ti-search text-base"></i>
                    <span>Cari</span>
                </button>
            </form>
        </div>
    </section>

    {{-- ── GRID ── --}}
    <section class="pb-12 bg-white">
        <div class="max-w-[1400px] mx-auto px-6 md:px-12 lg:px-20">

            @if($mitras->isEmpty())
                {{-- Empty state --}}
                <div class="flex flex-col items-center justify-center py-24 text-center">
                    <div class="w-20 h-20 bg-gray-100 rounded-2xl flex items-center justify-center mb-5">
                        <i class="ti ti-building-off text-4xl text-gray-400"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Tidak ada perusahaan ditemukan</h3>
                    <p class="text-gray-500 text-sm mb-6 max-w-xs">Coba ubah kata kunci pencarian atau filter industri yang kamu gunakan.</p>
                    <a href="{{ route('mitra.index') }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition-colors no-underline">
                        <i class="ti ti-refresh text-base"></i>
                        Reset Pencarian
                    </a>
                </div>
            @else
                {{-- Active filters indicator --}}
                @if(request('search') || request('industry'))
                    <div class="flex items-center gap-2 mb-6 text-sm text-gray-500">
                        <i class="ti ti-filter text-blue-500"></i>
                        <span>Menampilkan <span class="text-gray-500">{{ $mitras->total() }}</span> perusahaan</span>
                        @if(request('search'))
                            <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 border border-blue-200 px-2.5 py-1 rounded-full text-xs font-medium">
                                "{{ request('search') }}"
                                <a href="{{ route('mitra.index', request()->except('search', 'page')) }}" class="hover:text-blue-900 no-underline">✕</a>
                            </span>
                        @endif
                        @if(request('industry'))
                            <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 border border-blue-200 px-2.5 py-1 rounded-full text-xs font-medium">
                                {{ request('industry') }}
                                <a href="{{ route('mitra.index', request()->except('industry', 'page')) }}" class="hover:text-blue-900 no-underline">✕</a>
                            </span>
                        @endif
                    </div>
                @endif

                {{-- Cards grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                    @foreach($mitras as $mitra)
                        <article class="group bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-lg hover:-translate-y-0.5 hover:border-blue-200 transition-all duration-200 flex flex-col">

                            {{-- Logo & Name --}}
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 rounded-lg overflow-hidden flex items-center justify-center shrink-0">
                                    @if($mitra->logo)
                                        <img src="{{ Storage::url($mitra->logo) }}"
                                             alt="{{ $mitra->name }}"
                                             class="w-full h-full object-cover" />
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center">
                                            <span class="text-white font-bold text-xl">
                                                {{ strtoupper(substr($mitra->name, 0, 2)) }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h2 class="text-base font-semibold text-gray-900 group-hover:text-blue-700 transition-colors leading-snug truncate">
                                        {{ $mitra->name }}
                                    </h2>
                                    <!-- @if($mitra->industry_type)
                                        <span class="inline-block mt-1 text-xs text-blue-700 bg-blue-50 border border-blue-100 px-2.5 py-0.5 rounded-full font-medium truncate max-w-full">
                                            {{ $mitra->industry_type }}
                                        </span>
                                    @endif -->
                                </div>
                            </div>

                            {{-- Address --}}
                            @if($mitra->address)
                                <div class="flex items-start gap-2 mb-4">
                                    <i class="ti ti-map-pin text-gray-400 text-sm mt-0.5 shrink-0"></i>
                                    <p class="text-xs md:text-sm text-gray-500 leading-relaxed line-clamp-2">{{ $mitra->address }}</p>
                                </div>
                            @endif
                            {{-- Industry  --}}
                            @if($mitra->industry_type)
                                <div class="flex items-start gap-2 mb-4">
                                    <i class="ti ti-building-factory-2 text-gray-400 text-sm mt-0.5 shrink-0"></i>
                                    <p class="text-xs md:text-sm text-gray-500 leading-relaxed line-clamp-2">{{ $mitra->industry_type }}</p>
                                </div>
                            @else
                                <span class="text-xs md:text-sm text-gray-400">—</span>
                            @endif
                        </article>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($mitras->hasPages())
                    <div class="mt-12 flex justify-center">
                        <div class="flex items-center gap-1">
                            {{-- Prev --}}
                            @if($mitras->onFirstPage())
                                <span class="px-3 py-2 text-sm text-gray-300 border border-gray-200 rounded-lg cursor-not-allowed">
                                    <i class="ti ti-chevron-left"></i>
                                </span>
                            @else
                                <a href="{{ $mitras->previousPageUrl() }}"
                                    class="px-3 py-2 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 hover:border-gray-300 transition-colors no-underline">
                                    <i class="ti ti-chevron-left"></i>
                                </a>
                            @endif

                            {{-- Pages --}}
                            @foreach($mitras->getUrlRange(1, $mitras->lastPage()) as $page => $url)
                                @if($page == $mitras->currentPage())
                                    <span class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 border border-blue-600 rounded-lg">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}"
                                        class="px-4 py-2 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 hover:border-gray-300 transition-colors no-underline">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach

                            {{-- Next --}}
                            @if($mitras->hasMorePages())
                                <a href="{{ $mitras->nextPageUrl() }}"
                                    class="px-3 py-2 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 hover:border-gray-300 transition-colors no-underline">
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

            @endif
        </div>
    </section>

@endsection
