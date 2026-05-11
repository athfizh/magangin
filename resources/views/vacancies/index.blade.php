@extends('layouts.main')

@section('title', 'Daftar Lowongan - MAGANGIN')

@section('content')
    <section class="py-12 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto px-6">
            <div class="mb-10 text-center space-y-5">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-medium text-slate-900 mb-2 leading-snug">
                    Daftar Lowongan Magang
                </h2>
                <p class="text-lg font-light text-gray-500 max-w-xl mx-auto">
                    Temukan peluang magang yang cocok dengan skill kamu — siapa tahu ini awal dari karier impianmu.
                </p>
            </div>

            {{-- Search + Filter Bar --}}
            <div class="my-10">
                <form method="GET" action="{{ route('vacancies.index') }}"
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
            
            {{-- Pagination Links --}}
            @if ($vacancies->hasPages())
                <div class="mt-10">
                    {{ $vacancies->links() }}
                </div>
            @endif

        </div>
    </section>

    @push('scripts')
        <script>
            function toggleFilter() {
                const panel = document.getElementById('filter-panel');
                const chevron = document.getElementById('filter-chevron');

                if (panel.classList.contains('hidden')) {
                    panel.classList.remove('hidden');
                    chevron.classList.add('rotate-180');
                } else {
                    panel.classList.add('hidden');
                    chevron.classList.remove('rotate-180');
                }
            }
        </script>
    @endpush
@endsection
