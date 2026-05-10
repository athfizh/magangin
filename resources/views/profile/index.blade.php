@extends('layouts.main')
@section('title', 'MAGANGIN - Profile')

@section('content')
    @php
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $profile = $user->studentProfile;
        $initial = strtoupper(substr($user->username, 0, 2));
        $active = $user->is_active;

        function getJurusanName($name): string
        {
            switch ($name) {
                case "TI":
                    return "Teknik Informatika";
                case "SI":
                    return "Sistem Informasi";
                case "MI":
                    return "Manajemen Informatika";
                default:
                    return "-";
            }
        }
    @endphp

    {{-- PROFILE HERO --}}
    <section class="py-16 px-6">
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
                        <div class="absolute bottom-1 right-1 w-5 h-5 bg-green-600 border-2 border-white rounded-full">
                        </div>
                    @endif
                </div>

                <div class="flex-1 text-center sm:text-left">
                    {{-- Nama & meta --}}
                    <h1 class="text-2xl font-semibold text-gray-700 mb-2.5">{{ $profile->full_name ?? $user->username }}</h1>

                    <div
                        class="flex flex-wrap items-center justify-center sm:justify-start gap-5 text-sm 2xl:text-base text-gray-700 font-medium mb-5">
                        <span>Semester {{ $profile->semester ?? '-' }}</span>
                        <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                        <span>{{ getJurusanName($profile->program_studi ?? '-') }}</span>
                        <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                        <span>Angkatan {{ $profile->angkatan ?? '-' }}</span>
                    </div>

                    {{-- Actions --}}
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-3">
                        <button
                            class="inline-flex cursor-pointer text-xs items-center gap-2.5 px-3.5 py-2.5  bg-gray-100 text-gray-700 font-semibold rounded-full hover:bg-blue-700 hover:text-white hover:-translate-y-0.5 duration-300 transition-all"
                            onclick="window.location.href='{{ route('profile.edit') }}'">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                            </svg>
                            Ubah Profil
                        </button>
                        <!-- BUtton Logout -->


                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="inline-flex cursor-pointer text-xs items-center gap-2.5 px-3.5 py-2.5  bg-red-100 text-red-700 font-semibold rounded-full hover:bg-red-700 hover:text-white hover:-translate-y-0.5 duration-300 transition-all">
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
            </div>

        </div>
    </section>

    {{-- TABS --}}
    <div class="border-b border-gray-200 bg-white">
        <div class="max-w-[1200px] mx-auto px-6 flex items-center overflow-x-auto no-scrollbar gap-8">
            <a href="{{ route('profile.show', ['tab' => 'ringkasan']) }}"
                class="py-4 text-sm font-medium whitespace-nowrap {{ $tab === 'ringkasan' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-slate-900 hover:text-blue-700' }}">Ringkasan</a>
            <a href="{{ route('profile.show', ['tab' => 'status']) }}" 
                class="py-4 text-sm font-medium whitespace-nowrap {{ $tab === 'status' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-slate-900 hover:text-blue-700' }}">Status Lamaran</a>
            <a href="{{ route('profile.show', ['tab' => 'logbooks']) }}" 
                class="py-4 text-sm font-medium whitespace-nowrap {{ $tab === 'logbooks' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-slate-900 hover:text-blue-700' }}">Log Books</a>
        </div>
    </div>

    {{-- CONTENT --}}
    <div class="bg-background">
        <div class="max-w-[1200px] mx-auto px-6 py-8 grid grid-cols-1 md:grid-cols-5 gap-1 md:gap-5 ">

            {{-- Kolom kiri --}}
            <div class="md:col-span-3 flex flex-col gap-6">
                @if($tab === 'ringkasan')
                    {{-- Informasi Profil --}}
                    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

                        <!-- Header -->
                        <div class="flex items-center gap-3 mb-4 bg-gray-50 py-6 border-b border-gray-200 px-6">
                            <div class="flex items-center justify-center w-10 h-10 rounded-md bg-blue-100">

                                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                                    <path fill="rgb(29, 67, 216)"
                                        d="M470.5 463.6C451.4 416.9 405.5 384 352 384L288 384C234.5 384 188.6 416.9 169.5 463.6C133.9 426.3 112 375.7 112 320C112 205.1 205.1 112 320 112C434.9 112 528 205.1 528 320C528 375.7 506.1 426.2 470.5 463.6zM430.4 496.3C398.4 516.4 360.6 528 320 528C279.4 528 241.6 516.4 209.5 496.3C216.8 459.6 249.2 432 288 432L352 432C390.8 432 423.2 459.6 430.5 496.3zM320 576C461.4 576 576 461.4 576 320C576 178.6 461.4 64 320 64C178.6 64 64 178.6 64 320C64 461.4 178.6 576 320 576zM320 304C297.9 304 280 286.1 280 264C280 241.9 297.9 224 320 224C342.1 224 360 241.9 360 264C360 286.1 342.1 304 320 304zM232 264C232 312.6 271.4 352 320 352C368.6 352 408 312.6 408 264C408 215.4 368.6 176 320 176C271.4 176 232 215.4 232 264z" />
                                </svg>
                            </div>

                            <h2 class="text-base font-semibold text-slate-900">
                                Informasi Pribadi & Akademik
                            </h2>
                        </div>


                        <!-- Content -->
                        <div class="px-6 pb-6"> <div
                            class="flex flex-col sm:flex-row py-4 border-b border-gray-100 last:border-0 last:pb-0 gap-1 sm:gap-4">
                            <span class="w-full sm:w-1/3 text-sm font-normal text-slate-900">Nama Lengkap</span>
                            <span class="flex-1 text-sm font-medium text-gray-900">{{ $profile->full_name ?? '-' }}</span>
                        </div>
                        <div
                            class="flex flex-col sm:flex-row py-4 border-b border-gray-100 last:border-0 last:pb-0 gap-1 sm:gap-4">
                            <span class="w-full sm:w-1/3 text-sm font-normal text-slate-900">NIM</span>
                            <span class="flex-1 text-sm font-medium text-gray-900">{{ $profile->nim ?? '-' }}</span>
                        </div>
                        <div
                            class="flex flex-col sm:flex-row py-4 border-b border-gray-100 last:border-0 last:pb-0 gap-1 sm:gap-4">
                            <span class="w-full sm:w-1/3 text-sm font-normal text-slate-900">Email Utama</span>
                            <span class="flex-1 text-sm font-medium text-gray-900">{{ $profile->email ?? '-' }}</span>
                        </div>
                        <div
                            class="flex flex-col sm:flex-row py-4 border-b border-gray-100 last:border-0 last:pb-0 gap-1 sm:gap-4">
                            <span class="w-full sm:w-1/3 text-sm font-normal text-slate-900">No. WhatsApp</span>
                            <span class="flex-1 text-sm font-medium text-gray-900">{{ $profile->no_hp ?? '-' }}</span>
                        </div>
                        <div
                            class="flex flex-col sm:flex-row py-4 border-b border-gray-100 last:border-0 last:pb-0 gap-1 sm:gap-4">
                            <span class="w-full sm:w-1/3 text-sm font-normal text-slate-900">Program Studi</span>
                            <span
                                class="flex-1 text-sm font-medium text-gray-900">{{ getJurusanName($profile->program_studi ?? '-') }}</span>
                        </div>
                        <div
                            class="flex flex-col sm:flex-row py-4 border-b border-gray-100 last:border-0 last:pb-0 gap-1 sm:gap-4">
                            <span class="w-full sm:w-1/3 text-sm font-normal text-slate-900">Kelas & Angkatan</span>
                            <span class="flex-1 text-sm font-medium text-gray-900">{{ $profile->kelas ?? '-' }} &mdash;
                                Angkatan {{ $profile->angkatan ?? '-' }} (Semester {{ $profile->semester ?? '-' }})</span>
                        </div></div>
                    </div>

                    {{-- Dokumen Pendukung --}}
                    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                        <!-- Header -->
                        <div class="flex items-center gap-3 mb-4 bg-gray-50 py-6 border-b border-gray-200 px-6">
                            <div class="flex items-center justify-center w-10 h-10 rounded-md bg-blue-100">
                                <!-- Icon (Heroicon) -->
                                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                                    <path fill="rgb(29, 67, 216)"
                                        d="M336 496L160 496C151.2 496 144 488.8 144 480L144 160C144 151.2 151.2 144 160 144L480 144C488.8 144 496 151.2 496 160L496 336L408 336C368.2 336 336 368.2 336 408L336 496zM476.1 384L384 476.1L384 408C384 394.7 394.7 384 408 384L476.1 384zM96 480C96 515.3 124.7 544 160 544L357.5 544C374.5 544 390.8 537.3 402.8 525.3L525.3 402.7C537.3 390.7 544 374.4 544 357.4L544 160C544 124.7 515.3 96 480 96L160 96C124.7 96 96 124.7 96 160L96 480z" />
                                </svg>
                            </div>

                            <h2 class="text-base font-medium text-slate-900">
                                Dokumen Pendukung & Keahlian
                            </h2>
                        </div>


                        <div class="px-6 pb-6"><div
                            class="flex flex-col sm:flex-row py-4 border-b border-gray-100 last:border-0 last:pb-0 gap-1 sm:gap-4">
                            <span class="w-full sm:w-1/3 text-sm font-normal text-slate-9000">CV ATS</span>
                            <span class="flex-1 text-sm font-semibold text-gray-900">
                                @if($profile && $profile->cv_path)
                                    <a href="{{ Storage::url($profile->cv_path) }}" target="_blank"
                                        class="text-blue-600 hover:underline inline-flex items-center gap-1.5"><svg width="14"
                                            height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                            </path>
                                        </svg> Lihat Berkas</a>
                                @else
                                    <span class="italic text-slate-500 font-normal">Belum diunggah</span>
                                @endif
                            </span>
                        </div>
                        <div
                            class="flex flex-col sm:flex-row py-4 border-b border-gray-100 last:border-0 last:pb-0 gap-1 sm:gap-4">
                            <span class="w-full sm:w-1/3 text-sm font-normal text-slate-900">KHS (Kartu Hasil Studi)</span>
                            <span class="flex-1 text-sm font-semibold text-gray-900">
                                @if($profile && $profile->khs_path)
                                    <a href="{{ Storage::url($profile->khs_path) }}" target="_blank"
                                        class="text-blue-600 hover:underline inline-flex items-center gap-1.5"><svg width="14"
                                            height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                            </path>
                                        </svg> Lihat Berkas</a>
                                @else
                                    <span class="italic text-slate-500 font-normal">Belum diunggah</span>
                                @endif
                            </span>
                        </div>
                        <div
                            class="flex flex-col sm:flex-row py-4 border-b border-gray-100 last:border-0 last:pb-0 gap-1 sm:gap-4">
                            <span class="w-full sm:w-1/3 text-sm font-normal text-slate-900">Keahlian Mahasiswa</span>
                            <span class="flex-1 flex flex-wrap gap-2 text-sm font-medium text-gray-900">
                                @php
                                $skillsList = $profile->skills ?? [];
                                if (is_string($skillsList)) {
                                    $skillsList = json_decode($skillsList, true) ?? [];
                                }
                            @endphp
                            @if(is_array($skillsList) && count($skillsList) > 0)
                                @foreach($skillsList as $skill)
                                    <span
                                        class="px-3 py-1.5 bg-blue-50 text-blue-700 text-xs rounded-lg border border-blue-300">{{ $skill }}</span>
                                @endforeach
                            @else
                                <span class="text-sm text-gray-400 italic">Belum ada skill yang ditambahkan.</span>
                            @endif
                            </span>
                        </div>
                    </div>
                </div>

                @elseif($tab === 'status')
                    {{-- STATUS LAMARAN --}}
                    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4 px-6 py-6 bg-gray-50 border-b border-gray-200">
                            <div class="flex items-center gap-3 ">
                                <div class="flex items-center justify-center w-10 h-10 rounded-md bg-blue-100">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <h2 class="text-base font-medium text-slate-900">Riwayat Lamaran</h2>
                            </div>

                            {{-- Filters --}}
                            <form method="GET" action="{{ route('profile.show') }}" class="flex flex-wrap items-center gap-3">
                                <input type="hidden" name="tab" value="status">
                                <select name="period_id" onchange="this.form.submit()" class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white outline-none">
                                    <option value="">Semua Periode</option>
                                    @foreach($periods as $p)
                                        <option value="{{ $p->id }}" {{ request('period_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                                    @endforeach
                                </select>
                                <select name="filter_status" onchange="this.form.submit()" class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white outline-none">
                                    <option value="">Semua Status</option>
                                    <option value="pending" {{ request('filter_status') === 'pending' ? 'selected' : '' }}>Menunggu Validasi</option>
                                    <option value="accepted" {{ request('filter_status') === 'accepted' ? 'selected' : '' }}>Diterima</option>
                                    <option value="rejected" {{ request('filter_status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                            </form>
                        </div>

                        <div class="flex flex-col gap-4 px-6 pb-6">
                            @forelse($applications as $app)
                                <div class="border border-gray-200 rounded-xl p-5 transition-colors bg-gray-50">
                                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                                        <div>
                                            <h3 class="text-lg font-medium text-blue-700">{{ $app->vacancy->mitra->name}}</h3>
                                            <p class="text-base font-medium text-slate-700 mt-2">{{ $app->position ?? 'Posisi Umum' }}</p>
                                            <div class="flex flex-wrap items-center gap-5 mt-5 text-xs text-gray-500">
                                                <span class="flex items-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    Lamar: {{ $app->applied_at->format('d M Y') }}
                                                </span>
                                                <span class="flex items-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    Periode: {{ $app->internshipPeriod->name ?? '-' }}
                                                </span>
                                                @if($app->status === 'accepted')
                                                    <span class="flex items-center gap-2">
                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                        </svg>
                                                        Dosen Pembimbing: {{ $app->lecturer->full_name ?? '-' }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="shrink-0">
                                            @if($app->status === 'pending')
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                    Menunggu Validasi
                                                </span>
                                            @elseif($app->status === 'accepted')
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                    Diterima
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                                    Ditolak
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-12 px-4 border border-dashed border-gray-200 rounded-xl bg-gray-50">
                                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <h3 class="text-sm font-medium text-gray-900 mb-1">Belum ada data lamaran</h3>
                                    <p class="text-xs text-gray-500">Anda belum melamar lowongan magang atau tidak ada data yang sesuai dengan filter.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                @elseif($tab === 'logbooks')

                    {{-- LOG BOOKS --}}
                    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                        {{-- Header --}}
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 px-6 py-5 bg-gray-50 border-b border-gray-200">
                            <div class="flex items-center gap-3">
                                <div class="flex items-center justify-center w-10 h-10 rounded-md bg-blue-100">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-base font-medium text-slate-900">Log Books Magang</h2>
                                    <p class="text-xs text-gray-500 mt-0.5">Catat aktivitas harian selama magang berlangsung</p>
                                </div>
                            </div>
                            <a href="{{ route('profile.logbooks.create') }}"
                                class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 transition-colors cursor-pointer">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                                Buat Logbook
                            </a>
                        </div>

                        {{-- Filter --}}
                        <form method="GET" action="{{ route('profile.show') }}"
                            class="flex flex-wrap items-end gap-3 px-6 py-4 border-b border-gray-100 bg-white">
                            {{-- Pertahankan state tab --}}
                            <input type="hidden" name="tab" value="logbooks">
                            <div class="flex-1 min-w-[160px]">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Periode</label>
                                <select name="period_id"
                                    class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
                                    <option value="">Semua Periode</option>
                                    @foreach($periods as $period)
                                        <option value="{{ $period->id }}" {{ request('period_id') == $period->id ? 'selected' : '' }}>
                                            {{ $period->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex-1 min-w-[160px]">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                                <select name="filter_status"
                                    class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
                                    <option value="">Semua Status</option>
                                    <option value="draft"             {{ request('filter_status') === 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="submitted"         {{ request('filter_status') === 'submitted' ? 'selected' : '' }}>Dikirim</option>
                                    <option value="revised"           {{ request('filter_status') === 'revised' ? 'selected' : '' }}>Revisi</option>
                                    <option value="approved_by_dosen" {{ request('filter_status') === 'approved_by_dosen' ? 'selected' : '' }}>Disetujui</option>
                                    <option value="rejected"          {{ request('filter_status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                            </div>
                            <div class="flex gap-2">
                                <button type="submit"
                                    class="px-4 py-2 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-700 transition-colors">
                                    Filter
                                </button>
                                <a href="{{ route('profile.show', ['tab' => 'logbooks']) }}"
                                    class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                                    Reset
                                </a>
                            </div>
                        </form>

                        {{-- Logbook Card List --}}
                        @if($logbooks->isEmpty())
                            <div class="flex flex-col items-center justify-center py-16 px-6 text-center">
                                <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center mb-4">
                                    <svg class="w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <p class="text-sm font-medium text-gray-700">Belum ada logbook</p>
                                <p class="text-xs text-gray-400 mt-1">Mulai catat aktivitas magang Anda dengan membuat logbook baru.</p>
                            </div>
                        @else
                            @php
                                $statusMap = [
                                    'draft' => ['label' => 'Draft', 'dot' => 'bg-gray-400', 'badge' => 'bg-gray-100 text-gray-600 border-gray-200'],
                                    'submitted' => ['label' => 'Dikirim', 'dot' => 'bg-amber-500', 'badge' => 'bg-amber-50 text-amber-700 border-amber-200'],
                                    'revised' => ['label' => 'Revisi Dikirim', 'dot' => 'bg-amber-500', 'badge' => 'bg-amber-50 text-amber-700 border-amber-200'],
                                    'approved_by_dosen' => ['label' => 'Disetujui', 'dot' => 'bg-emerald-500', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                                    'approved_by_mentor' => ['label' => 'Disetujui', 'dot' => 'bg-emerald-500', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                                    'rejected' => ['label' => 'Ditolak', 'dot' => 'bg-red-500', 'badge' => 'bg-red-50 text-red-700 border-red-200'],
                                ];
                            @endphp
                            <div class="flex flex-col divide-y px-6 divide-gray-200">
                                @foreach($logbooks as $logbook)
                                    @php
                                        $s = $statusMap[$logbook->status] ?? $statusMap['draft'];
                                        $preview = $logbook->activities->take(2);
                                        $remaining = $logbook->activities->count() - 2;
                                    @endphp
                                    <a href="{{ route('profile.logbooks.show', $logbook->id) }}"
                                        class="block  py-5 hover:bg-gray-50/50 transition-colors group">

                                        {{-- Metadata baris atas --}}
                                        <div class="flex items-center justify-between gap-3 mb-3">
                                            <div class="flex items-center gap-5 flex-wrap">
                                                {{-- Rentang tanggal --}}
                                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-600">
                                                    {{ $logbook->start_date->isoFormat('D MMM YYYY') }}
                                                    <span class="text-gray-400">–</span>
                                                    {{ $logbook->end_date->isoFormat('D MMM YYYY') }}
                                                </span>
                                                {{-- Jumlah aktivitas --}}
                                                <span class="text-xs text-gray-500">
                                                    {{ $logbook->activities->count() }} aktivitas
                                                </span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                {{-- Status badge --}}
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium border shrink-0 {{ $s['badge'] }}">
                
                                                    {{ $s['label'] }}
                                                </span>
                                                <svg class="w-4 h-4 text-gray-300 group-hover:text-gray-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </div>
                                        </div>

                                        {{-- Preview 2 aktivitas --}}
                                        @if($preview->isNotEmpty())
                                            <div class="flex flex-col gap-1.5">
                                                @foreach($preview as $activity)
                                                    <div class="flex items-center gap-3 font-medium text-xs">
                                                        <span class="shrink-0 text-gray-500 w-24">
                                                            {{ \Carbon\Carbon::parse($activity->date)->isoFormat('ddd, D MMM') }}
                                                        </span>
                                                        <span class="text-gray-700 line-clamp-1 flex-1">{{ $activity->activity ?: '-' }}</span>
                                                    </div>
                                                @endforeach
                                                @if($remaining > 0)
                                                    <p class="text-xs text-gray-500 mt-0.5">+{{ $remaining }} aktivitas lainnya…</p>
                                                @endif
                                            </div>
                                        @else
                                            <p class="text-xs text-gray-500 italic">Belum ada entri aktivitas.</p>
                                        @endif

                                        <div class="flex gap-3 mt-4">
                                            <!-- icon centang berhasil -->
                                            <div class="flex items-center gap-2 ">
                                                <svg class="w-5 h-5 {{ $logbook->dosen_approved_at ? 'text-green-500' : 'text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                <span class="text-xs font-medium text-gray-600 line-clamp-1 flex-1">Dosen Pembimbing</span>
                                            </div>

                                            <div class="flex items-center gap-2">
                                                <svg class="w-5 h-5 {{ $logbook->mentor_approved_at ? 'text-green-500' : 'text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                <span class="text-xs font-medium text-gray-600 line-clamp-1 flex-1">Mentor</span>
                                            </div>
                                        </div>

                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>

                @endif
            </div>

            <div class="flex md:col-span-2 flex-col gap-5">
                @if($tab == 'ringkasan')
                <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

                        <!-- Header -->
                        <div class="flex items-center gap-3 mb-4 bg-gray-50 py-6 border-b border-gray-200 px-6">
                            <div class="flex items-center justify-center w-10 h-10 rounded-md bg-blue-100">

                                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                                    <path fill="rgb(29, 67, 216)"
                                        d="M470.5 463.6C451.4 416.9 405.5 384 352 384L288 384C234.5 384 188.6 416.9 169.5 463.6C133.9 426.3 112 375.7 112 320C112 205.1 205.1 112 320 112C434.9 112 528 205.1 528 320C528 375.7 506.1 426.2 470.5 463.6zM430.4 496.3C398.4 516.4 360.6 528 320 528C279.4 528 241.6 516.4 209.5 496.3C216.8 459.6 249.2 432 288 432L352 432C390.8 432 423.2 459.6 430.5 496.3zM320 576C461.4 576 576 461.4 576 320C576 178.6 461.4 64 320 64C178.6 64 64 178.6 64 320C64 461.4 178.6 576 320 576zM320 304C297.9 304 280 286.1 280 264C280 241.9 297.9 224 320 224C342.1 224 360 241.9 360 264C360 286.1 342.1 304 320 304zM232 264C232 312.6 271.4 352 320 352C368.6 352 408 312.6 408 264C408 215.4 368.6 176 320 176C271.4 176 232 215.4 232 264z" />
                                </svg>
                            </div>
                            <h2 class="text-base font-semibold text-slate-900">
                                Informasi Magang
                            </h2>
                        </div>


                        <!-- Content -->
                        <div class="px-6 pb-6">
                            @if($activeApplication)
                                <div
                                class="flex flex-col sm:flex-row py-4 border-b border-gray-100 last:border-0 last:pb-0 gap-1 sm:gap-4">
                                    <span class="w-full sm:w-1/2 text-sm font-normal text-slate-900">Dosen Pembimbing</span>
                                    <span class="flex-1 text-sm font-medium text-gray-900">{{ $activeApplication->lecturer->full_name ?? '-' }}</span>
                                </div>
                                <div
                                class="flex flex-col sm:flex-row py-4 border-b border-gray-100 last:border-0 last:pb-0 gap-1 sm:gap-4">
                                    <span class="w-full sm:w-1/2 text-sm font-normal text-slate-900">Mentor Lapangan</span>
                                    <span class="flex-1 text-sm font-medium text-gray-900">{{ $activeApplication->mentor->full_name ?? '-' }}</span>
                                </div>
                                 <div
                                class="flex flex-col sm:flex-row py-4 border-b border-gray-100 last:border-0 last:pb-0 gap-1 sm:gap-4">
                                    <span class="w-full sm:w-1/2 text-sm font-normal text-slate-900">Mitra</span>
                                    <span class="flex-1 text-sm font-medium text-gray-900">{{ $activeApplication->vacancy->mitra->name ?? '-' }}</span>
                                </div>
                                 <div
                                class="flex flex-col sm:flex-row py-4 border-b border-gray-100 last:border-0 last:pb-0 gap-1 sm:gap-4">
                                    <span class="w-full sm:w-1/2 text-sm font-normal text-slate-900">Lokasi</span>
                                    <span class="flex-1 text-sm font-medium text-gray-900">{{ $activeApplication->vacancy->mitra->address ?? '-' }}</span>
                                </div>
                                 <div
                                class="flex flex-col sm:flex-row py-4 border-b border-gray-100 last:border-0 last:pb-0 gap-1 sm:gap-4">
                                    <span class="w-full sm:w-1/2 text-sm font-normal text-slate-900">Posisi</span>
                                    <span class="flex-1 text-sm font-medium text-gray-900">{{ $activeApplication->position ?? '-' }}</span>
                                </div>
                                 <div
                                class="flex flex-col sm:flex-row py-4 border-b border-gray-100 last:border-0 last:pb-0 gap-1 sm:gap-4">
                                    <span class="w-full sm:w-1/2 text-sm font-normal text-slate-900">Periode Magang</span>
                                    <span class="flex-1 text-sm font-medium text-gray-900">{{ $activeApplication->internshipPeriod->name ?? '-' }}</span>
                                </div>
                            @else
                                <div class="py-6 text-center text-sm text-gray-500">
                                    Kamu belum memiliki magang yang sedang aktif.
                                </div>
                            @endif
                        </div>
                </div>
                @endif
                {{-- Logout --}}
                <!-- <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-red-100 border-red-300     hover:bg-red-200 text-red-700 rounded-xl text-sm font-semibold cursor-pointer transition-colors border">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" y1="12" x2="9" y2="12" />
                        </svg>
                        Keluar dari Akun
                    </button>
                </form> -->
            </div>
        </div>
        </div>
    </div>

@endsection