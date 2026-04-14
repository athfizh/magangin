@extends('layouts.main')
@section('title', 'MAGANGIN - Sistem Informasi Manajemen Magang')

@push('styles')
    <!-- Styles handled by Vite Tailwind -->
@endpush

@section('content')
    @php
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $profile = $user->studentProfile;
        $initial = strtoupper(substr($user->username, 0, 2));
        $active = $user->is_active;
    @endphp

    {{-- ══════════════════════
    PROFILE HERO
    ══════════════════════ --}}
    <section class="bg-[#F3F4F4] py-16 px-6">
        <div class="max-w-[1200px] mx-auto">

            <div class="w-fit mx-auto flex flex-col sm:flex-row items-center sm:items-start gap-6">
                {{-- Avatar --}}
                <div class="relative shrink-0">
                    <div
                        class="w-24 h-24 rounded-full bg-blue-100  flex items-center justify-center text-3xl font-black text-blue-600 tracking-tighter overflow-hidden">
                        @if($profile && $profile->photo_path)
                            <img src="{{ Storage::url($profile->photo_path) }}" alt="Avatar" class="w-full h-full object-cover">
                        @else
                            {{ $initial }}
                        @endif
                    </div>
                    @if($active)
                        <div class="absolute bottom-1 right-1 w-5 h-5 bg-blue-700 border-2 border-white rounded-full">
                        </div>
                    @endif
                </div>

                <div class="flex-1 text-center sm:text-left">
                    {{-- Nama & meta --}}
                    <h1 class="text-2xl font-medium! text-gray-900 mb-1">{{ $profile->full_name ?? $user->username }}</h1>

                    <div
                        class="flex flex-wrap items-center justify-center sm:justify-start gap-5 text-sm text-slate-600 font-normal! mb-4">
                        <span>Semester {{ $profile->semester ?? '-' }}</span>
                        <span class="w-[0.8px] h-4 rounded-full bg-slate-600"></span>
                        <span>{{ $profile->program_studi ?? 'Program Studi -' }}</span>
                        <span class="w-[0.8px] h-4 rounded-full bg-slate-600"></span>
                        <span>{{ $profile->tahun_ajaran ?? 'Tahun Ajaran -' }}</span>
                    </div>

                    {{-- Actions --}}
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-3">
                        <button
                            class="inline-flex items-center gap-3 px-4 py-2.5 border border-black bg-blue-700 text-white font-normal! text-sm rounded-lg hover:bg-blue-700 transition-colors shadow-sm"
                            onclick="window.location.href='{{ route('profile.edit') }}'">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                            </svg>
                            Edit Profil
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- ══════════════════════
    TABS
    ══════════════════════ --}}
    <div class="border-b border-gray-200 bg-white">
        <div class="max-w-[1200px] mx-auto px-6 flex items-center overflow-x-auto no-scrollbar gap-8">
            <a href="{{ route('profile.show') }}"
                class="py-4 text-sm font-semibold text-blue-600 border-b-2 border-blue-600 whitespace-nowrap">Ringkasan</a>
            <a href="#" class="py-4 text-sm font-medium text-gray-500 hover:text-gray-900 whitespace-nowrap">Laporan
                Magang</a>
            <a href="#" class="py-4 text-sm font-medium text-gray-500 hover:text-gray-900 whitespace-nowrap">Jadwal</a>
            <a href="#" class="py-4 text-sm font-medium text-gray-500 hover:text-gray-900 whitespace-nowrap">Notifikasi</a>
        </div>
    </div>

    {{-- ══════════════════════
    CONTENT
    ══════════════════════ --}}
    <div class="max-w-[1200px] mx-auto px-6 py-8 grid grid-cols-1 md:grid-cols-[1fr_300px] gap-8">

        {{-- Kolom kiri --}}
        <div class="flex flex-col gap-6">
            {{-- Informasi Profil --}}
            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-100">
                    <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Informasi Pribadi & Akademik</div>
                </div>

                <div class="flex flex-col sm:flex-row py-3 border-b border-gray-50 last:border-0 last:pb-0 gap-1 sm:gap-4">
                    <span class="w-full sm:w-1/3 text-sm font-medium text-gray-500">Nama Lengkap</span>
                    <span class="flex-1 text-sm font-bold text-gray-900">{{ $profile->full_name ?? '-' }}</span>
                </div>
                <div class="flex flex-col sm:flex-row py-3 border-b border-gray-50 last:border-0 last:pb-0 gap-1 sm:gap-4">
                    <span class="w-full sm:w-1/3 text-sm font-medium text-gray-500">NIM</span>
                    <span class="flex-1 text-sm font-bold text-gray-900">{{ $profile->nim ?? '-' }}</span>
                </div>
                <div class="flex flex-col sm:flex-row py-3 border-b border-gray-50 last:border-0 last:pb-0 gap-1 sm:gap-4">
                    <span class="w-full sm:w-1/3 text-sm font-medium text-gray-500">Email Utama</span>
                    <span class="flex-1 text-sm font-bold text-gray-900">{{ $profile->email ?? '-' }}</span>
                </div>
                <div class="flex flex-col sm:flex-row py-3 border-b border-gray-50 last:border-0 last:pb-0 gap-1 sm:gap-4">
                    <span class="w-full sm:w-1/3 text-sm font-medium text-gray-500">No. WhatsApp</span>
                    <span class="flex-1 text-sm font-bold text-gray-900">{{ $profile->no_hp ?? '-' }}</span>
                </div>
                <div class="flex flex-col sm:flex-row py-3 border-b border-gray-50 last:border-0 last:pb-0 gap-1 sm:gap-4">
                    <span class="w-full sm:w-1/3 text-sm font-medium text-gray-500">Program Studi</span>
                    <span class="flex-1 text-sm font-bold text-gray-900">{{ $profile->program_studi ?? '-' }}</span>
                </div>
                <div class="flex flex-col sm:flex-row py-3 border-b border-gray-50 last:border-0 last:pb-0 gap-1 sm:gap-4">
                    <span class="w-full sm:w-1/3 text-sm font-medium text-gray-500">Kelas & Tahun Ajaran</span>
                    <span class="flex-1 text-sm font-bold text-gray-900">{{ $profile->kelas ?? '-' }} &mdash;
                        {{ $profile->tahun_ajaran ?? '-' }}</span>
                </div>
            </div>

            {{-- Dokumen Pendukung --}}
            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-6 pb-4 border-b border-gray-100">
                    Dokumen Pendukung</div>

                <div class="flex flex-col sm:flex-row py-3 border-b border-gray-50 last:border-0 last:pb-0 gap-1 sm:gap-4">
                    <span class="w-full sm:w-1/3 text-sm font-medium text-gray-500">CV ATS Terbaru</span>
                    <span class="flex-1 text-sm font-bold text-gray-900">
                        @if($profile && $profile->cv_path)
                            <a href="{{ Storage::url($profile->cv_path) }}" target="_blank"
                                class="text-blue-600 hover:underline inline-flex items-center gap-1.5"><svg width="14"
                                    height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                    </path>
                                </svg> Lihat Berkas</a>
                        @else
                            <span class="italic text-gray-400 font-normal">Belum diunggah</span>
                        @endif
                    </span>
                </div>
                <div class="flex flex-col sm:flex-row py-3 border-b border-gray-50 last:border-0 last:pb-0 gap-1 sm:gap-4">
                    <span class="w-full sm:w-1/3 text-sm font-medium text-gray-500">KHS Semester Lalu</span>
                    <span class="flex-1 text-sm font-bold text-gray-900">
                        @if($profile && $profile->khs_path)
                            <a href="{{ Storage::url($profile->khs_path) }}" target="_blank"
                                class="text-blue-600 hover:underline inline-flex items-center gap-1.5"><svg width="14"
                                    height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                    </path>
                                </svg> Lihat Berkas</a>
                        @else
                            <span class="italic text-gray-400 font-normal">Belum diunggah</span>
                        @endif
                    </span>
                </div>
            </div>

            {{-- Keahlian --}}
            <!-- <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                                        <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-6 pb-4 border-b border-gray-100">Keahlian (Skills)</div>
                                        <div class="flex flex-wrap gap-2">
                                            @php
                                                $skillsList = $profile->skills ?? [];
                                                if (is_string($skillsList)) {
                                                    $skillsList = json_decode($skillsList, true) ?? [];
                                                }
                                            @endphp
                                            @if(is_array($skillsList) && count($skillsList) > 0)
                                                @foreach($skillsList as $skill)
                                                    <span class="px-3 py-1.5 bg-blue-50 text-blue-700 text-xs font-bold rounded-lg border border-blue-100">{{ $skill }}</span>
                                                @endforeach
                                            @else
                                                <span class="text-sm text-gray-400 italic">Belum ada skill yang ditambahkan.</span>
                                            @endif
                                        </div>
                                    </div> -->
        </div>

        {{-- Kolom kanan (sidebar) --}}
        <div class="flex flex-col gap-5">

            {{-- Status Magang --}}
            <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
                <div
                    class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-4 pb-3 border-b border-gray-100">
                    Status Magang</div>
                <div class="flex items-center gap-3">
                    <div class="w-2 h-2 rounded-full bg-gray-300"></div>
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-medium text-gray-500 mb-0.5">Periode berjalan</div>
                        <div class="text-sm font-bold text-gray-400 truncate">Belum Mulai</div>
                    </div>
                </div>
            </div>

            {{-- Dosen Pembimbing --}}
            <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
                <div
                    class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-4 pb-3 border-b border-gray-100">
                    Dosen Pembimbing</div>
                <div class="flex items-center gap-3">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#D1D5DB" stroke-width="1.5"
                        stroke-linecap="round" stroke-linejoin="round" class="shrink-0">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                    <span class="text-sm font-bold text-gray-400 truncate">Belum ditentukan</span>
                </div>
            </div>

            {{-- Tempat Magang --}}
            <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
                <div
                    class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-4 pb-3 border-b border-gray-100">
                    Tempat Magang</div>
                <div class="flex items-center gap-3">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#D1D5DB" stroke-width="1.5"
                        stroke-linecap="round" stroke-linejoin="round" class="shrink-0">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        <polyline points="9 22 9 12 15 12 15 22" />
                    </svg>
                    <span class="text-sm font-bold text-gray-400 truncate">Belum terdaftar</span>
                </div>
            </div>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl text-sm font-bold transition-colors border border-red-100 mt-2">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" y1="12" x2="9" y2="12" />
                    </svg>
                    Keluar dari Akun
                </button>
            </form>

        </div>
    </div>
@endsection