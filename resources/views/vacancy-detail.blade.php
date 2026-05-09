@extends('layouts.main')

@section('title', (is_array($vacancy->position[0] ?? null) ? $vacancy->position[0]['name'] ?? 'Lowongan' : ($vacancy->position[0] ?? 'Lowongan')) . ' — ' . $vacancy->company_name . ' | MAGANGIN')

@section('content')
    <div class="min-h-screen bg-gray-50 py-10 px-4">
        <div class="max-w-7xl mx-auto">

            {{-- Back Button --}}
            <a href="{{ route('home') }}#lowongan"
                class="inline-flex items-center gap-3 text-sm text-slate-500 hover:text-blue-700 mb-8 no-underline transition-colors duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar Lowongan
            </a>

            {{-- Notification --}}
            @if (session('success'))
                <div
                    class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-start gap-3">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex items-start gap-3">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-sm font-medium">{{ session('error') }}</p>
                </div>
            @endif

            {{-- Two-column Grid Layout --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

                {{-- LEFT: Vacancy Detail --}}
                <div class="lg:col-span-2 flex flex-col gap-6">

                    {{-- Header Card --}}
                    <div class="bg-white border border-gray-200 rounded-2xl p-6">
                        {{-- Status Badge + Date --}}
                        <div class="flex flex-wrap items-center gap-2 mb-4">
                            @if($vacancy->is_active && $vacancy->end_date >= now()->startOfDay())
                                <span
                                    class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Lowongan Aktif
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center gap-1.5 text-xs font-medium text-red-600 bg-red-50 border border-red-200 px-2.5 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                    Ditutup
                                </span>
                            @endif
                            <span class="text-xs text-slate-400">Batas lamar:
                                {{ $vacancy->end_date->format('d M Y') }}</span>
                        </div>

                        {{-- Company & Title --}}
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-slate-500 font-normal mb-1">{{ $vacancy->company_name }}</p>
                                <h1 class="text-xl font-semibold text-slate-900 leading-snug">
                                    {{ implode(', ', array_map(fn($p) => is_array($p) ? $p['name'] ?? '' : $p, $vacancy->position ?? [])) ?: 'Open Position' }}
                                </h1>
                            </div>
                        </div>

                        {{-- Meta Pills --}}
                        <div class="flex flex-wrap gap-2 mt-5">
                            @if($vacancy->location)
                                <span
                                    class="inline-flex items-center gap-1.5 text-xs text-slate-600 bg-gray-100 border border-gray-200 px-3 py-1.5 rounded-full">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{ $vacancy->location }}
                                </span>
                            @endif
                            <span
                                class="inline-flex items-center gap-1.5 text-xs text-slate-600 bg-gray-100 border border-gray-200 px-3 py-1.5 rounded-full">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Kuota: {{ $vacancy->quota }} orang
                            </span>
                            <span
                                class="inline-flex items-center gap-1.5 text-xs text-slate-600 bg-gray-100 border border-gray-200 px-3 py-1.5 rounded-full">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                Ditambahkan: {{ $vacancy->created_at->format('d M Y') }}
                            </span>
                        </div>

                        {{-- Position Tags --}}
                        @if(count($vacancy->position ?? []) > 0)
                            <div class="flex flex-wrap gap-1.5 mt-4">
                                @foreach($vacancy->position as $pos)
                                    <span
                                        class="text-xs text-blue-700 bg-blue-50 border border-blue-100 px-2.5 py-1 rounded-full font-medium">{{ is_array($pos) ? $pos['name'] ?? 'Position' : $pos }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Description Card --}}
                    <div class="bg-white border border-gray-200 rounded-2xl p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center">
                                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-700">Deskripsi Lowongan</h2>
                        </div>
                        <div
                            class="text-sm text-slate-600 leading-relaxed [&_p]:mb-4 last:[&_p]:mb-0 [&_ul]:list-disc [&_ul]:pl-5 [&_ul]:mb-4 [&_ol]:list-decimal [&_ol]:pl-5 [&_ol]:mb-4 [&_li]:mb-1 [&_strong]:font-semibold [&_b]:font-semibold [&_a]:text-blue-600 hover:[&_a]:text-blue-800 [&_a]:underline">
                            {!! $vacancy->description !!}</div>
                    </div>

                    {{-- Apply Button (bottom of left column) --}}
                    <div class="bg-white border border-gray-200 rounded-2xl p-6">
                        @auth
                            @if(auth()->user()->role === 'student')
                                @if($hasApplied)
                                    <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 rounded-xl">
                                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <div>
                                            <p class="text-sm font-semibold text-emerald-800">Lamaran Terkirim</p>
                                            <p class="text-xs text-emerald-600 mt-0.5">Anda sudah melamar ke lowongan ini. Pantau
                                                statusnya di halaman profil.</p>
                                        </div>
                                    </div>
                                @elseif($existingApp)
                                    <div class="flex items-center gap-3 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                                        <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <div>
                                            <p class="text-sm font-semibold text-amber-800">Lamaran Sedang Diproses</p>
                                            <p class="text-xs text-amber-600 mt-0.5">Anda masih memiliki lamaran aktif di tempat lain.
                                                Anda baru bisa melamar lagi jika lamaran sebelumnya ditolak.</p>
                                        </div>
                                    </div>
                                @elseif(!$vacancy->is_active || $vacancy->end_date < now()->startOfDay())
                                    <div class="flex items-center gap-3 p-4 bg-gray-50 border border-gray-200 rounded-xl">
                                        <svg class="w-5 h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                        </svg>
                                        <p class="text-sm text-gray-500">Lowongan ini sudah ditutup.</p>
                                    </div>
                                @else
                                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                                        <div class="flex-1">
                                            <p class="text-sm font-semibold text-slate-800">Tertarik dengan posisi ini?</p>
                                            <p class="text-xs text-slate-500 mt-0.5">Pilih posisi dan pastikan profil Anda sudah lengkap
                                                sebelum melamar.</p>
                                        </div>
                                        <form action="{{ route('vacancies.apply', $vacancy) }}" method="POST"
                                            class="w-full sm:w-auto flex flex-col gap-3">
                                            @csrf
                                            @if(count($vacancy->position ?? []) > 0)
                                                <div class="w-full">
                                                    <select name="position" required
                                                        class="w-full sm:min-w-[200px] text-sm border border-gray-300 rounded-xl px-4 py-2.5 text-slate-700 bg-white hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition-all cursor-pointer">
                                                        <option value="" disabled selected>-- Pilih Posisi --</option>
                                                        @foreach($vacancy->position as $pos)
                                                            @php $posName = is_array($pos) ? $pos['name'] ?? '' : $pos; @endphp
                                                            <option value="{{ $posName }}">{{ $posName }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('position')
                                                        <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            @endif
                                            <button type="submit" id="btn-apply"
                                                class="inline-flex justify-center items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-semibold text-white bg-blue-700 hover:bg-blue-800 border border-blue-700 transition duration-200 active:scale-95 whitespace-nowrap">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                Lamar Sekarang
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            @endif
                        @else
                            {{-- Guest CTA --}}
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div>
                                    <p class="text-sm font-semibold text-slate-800">Ingin melamar posisi ini?</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Login terlebih dahulu untuk dapat mengajukan
                                        lamaran.</p>
                                </div>
                                <a href="{{ route('login') }}"
                                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-semibold text-white bg-blue-700 hover:bg-blue-800 transition duration-200 no-underline whitespace-nowrap">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                    </svg>
                                    Login untuk Melamar
                                </a>
                            </div>
                        @endauth
                    </div>

                </div>

                {{-- RIGHT: Student Profile Card --}}
                <div class="lg:col-span-1 flex flex-col gap-4">

                    @auth
                        @if(auth()->user()->role === 'student')
                            @php
                                $p = $profile;
                                $isPersonalOk = $p && !empty($p->full_name) && !empty($p->nim) && !empty($p->email) && !empty($p->no_hp) && !empty($p->program_studi) && !empty($p->kelas) && !empty($p->angkatan);
                                $isDocsOk = $p && !empty($p->cv_path) && !empty($p->khs_path);
                                $isSkillsOk = $p && !empty($p->skills) && is_array($p->skills) && count($p->skills) > 0;
                                $isPortoOk = $p && !empty($p->portofolio_url);
                                $isAllOk = $isPersonalOk && $isDocsOk && $isSkillsOk && $isPortoOk;
                            @endphp

                            {{-- Profile Summary --}}
                            <div class="bg-white border border-gray-200 rounded-2xl p-5">
                                {{-- Avatar + Name --}}
                                <div class="flex flex-col items-center text-center pb-5 border-b border-gray-100 mb-5">
                                    @if($p && $p->photo_path)
                                        <img src="{{ Storage::url($p->photo_path) }}" alt="Foto {{ $p->full_name }}"
                                            class="w-16 h-16 rounded-full object-cover ring-2 ring-blue-100 mb-3">
                                    @else
                                        <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center mb-3">
                                            <svg class="w-7 h-7 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                    @endif
                                    <p class="text-sm font-semibold text-slate-800">{{ $p?->full_name ?? auth()->user()->username }}
                                    </p>
                                    <p class="text-xs text-slate-400 mt-0.5">{{ $p?->nim ?? '—' }}</p>
                                    @if($p?->program_studi)
                                        <span
                                            class="mt-2 text-xs font-medium text-blue-700 bg-blue-50 border border-blue-100 px-2.5 py-0.5 rounded-full">{{ $p->program_studi }}</span>
                                    @endif
                                </div>

                                {{-- Profile Completeness --}}
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 mb-3">Kelengkapan Profil</p>
                                <div class="flex flex-col gap-2">
                                    @php
                                        $checks = [
                                            'Data Pribadi' => $isPersonalOk,
                                            'Dokumen (CV & KHS)' => $isDocsOk,
                                            'Keahlian (Skills)' => $isSkillsOk,
                                            'Link Portofolio' => $isPortoOk,
                                        ];
                                    @endphp
                                    @foreach($checks as $label => $ok)
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs text-slate-600">{{ $label }}</span>
                                            @if($ok)
                                                <span class="inline-flex items-center gap-1 text-xs font-medium text-emerald-700">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                            d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    Lengkap
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 text-xs font-medium text-red-500">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                            d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                    Belum
                                                </span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>

                                {{-- Warning if incomplete --}}
                                @if(!$isAllOk)
                                    <div class="mt-4 p-3 bg-amber-50 border border-amber-200 rounded-lg">
                                        <p class="text-xs text-amber-700">Lengkapi profil Anda agar dapat melamar lowongan ini.</p>
                                    </div>
                                    <a href="{{ route('profile.edit') }}"
                                        class="mt-3 flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl text-sm font-medium text-blue-700 border border-blue-200 hover:bg-blue-700 hover:text-white transition duration-200 no-underline">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Lengkapi Profil
                                    </a>
                                @endif
                            </div>

                            {{-- Skills --}}
                            @if($p && !empty($p->skills) && is_array($p->skills) && count($p->skills) > 0)
                                <div class="bg-white border border-gray-200 rounded-2xl p-5">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 mb-3">Keahlian Saya</p>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($p->skills as $skill)
                                            <span
                                                class="text-xs text-slate-700 bg-slate-100 border border-slate-200 px-2.5 py-1 rounded-full">{{ $skill }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            {{-- Links --}}
                            @php
                                $links = array_filter([
                                    'LinkedIn' => $p?->linkedin_url,
                                    'GitHub' => $p?->github_url,
                                    'Portofolio' => $p?->portofolio_url,
                                    'Dribbble' => $p?->dribbble_url,
                                    'Kaggle' => $p?->kaggle_url,
                                ]);
                            @endphp
                            @if(count($links) > 0)
                                <div class="bg-white border border-gray-200 rounded-2xl p-5">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 mb-3">Tautan</p>
                                    <div class="flex flex-col gap-2">
                                        @foreach($links as $label => $url)
                                            <a href="{{ $url }}" target="_blank" rel="noopener"
                                                class="flex items-center gap-2 text-xs text-blue-600 hover:text-blue-800 no-underline truncate transition-colors">
                                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                                </svg>
                                                {{ $label }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                        @endif
                    @else
                        {{-- Guest prompt --}}
                        <div class="bg-white border border-gray-200 rounded-2xl p-6 text-center">
                            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-slate-800 mb-1">Belum Login</p>
                            <p class="text-xs text-slate-500 mb-4">Login untuk melihat profil dan melamar lowongan ini.</p>
                            <a href="{{ route('login') }}"
                                class="inline-flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl text-sm font-medium text-white bg-blue-700 hover:bg-blue-800 transition duration-200 no-underline">
                                Login Sekarang
                            </a>
                        </div>
                    @endauth

                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>lucide.createIcons();</script>
@endpush