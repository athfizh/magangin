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
                        <div class="absolute bottom-1 right-1 w-5 h-5 bg-blue-700 border-2 border-white rounded-full">
                        </div>
                    @endif
                </div>

                <div class="flex-1 text-center sm:text-left">
                    {{-- Nama & meta --}}
                    <h1 class="text-2xl font-medium! text-gray-900 mb-2.5">{{ $profile->full_name ?? $user->username }}</h1>

                    <div
                        class="flex flex-wrap items-center justify-center sm:justify-start gap-5 text-sm text-slate-800 font-normal! mb-5">
                        <span>Semester {{ $profile->semester ?? '-' }}</span>
                        <span class="w-[0.8px] h-4 rounded-full bg-slate-600"></span>
                        <span>{{ getJurusanName($profile->program_studi ?? '-') }}</span>
                        <span class="w-[0.8px] h-4 rounded-full bg-slate-600"></span>
                        <span>Angkatan {{ $profile->angkatan ?? '-' }}</span>
                    </div>

                    {{-- Actions --}}
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-3">
                        <button
                            class="inline-flex cursor-pointer text-sm items-center gap-2.5 px-4.5 py-2 border border-gray-300 bg-white text-slate-900 font-normal rounded-full hover:bg-blue-700 hover:text-white hover:-translate-y-0.5 duration-300 transition-all"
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

    {{-- TABS --}}
    <div class="border-b border-gray-200 bg-white">
        <div class="max-w-[1200px] mx-auto px-6 flex items-center overflow-x-auto no-scrollbar gap-8">
            <a href="{{ route('profile.show') }}"
                class="py-4 text-sm font-medium text-blue-600 border-b-2 border-blue-600 whitespace-nowrap">Ringkasan</a>
            <a href="#" class="py-4 text-sm font-medium text-slate-900 hover:text-blue-700 whitespace-nowrap">Laporan
                Magang</a>
            <a href="#" class="py-4 text-sm font-medium text-slate-900 hover:text-blue-700 whitespace-nowrap">Jadwal</a>
            <a href="#" class="py-4 text-sm font-medium text-slate-900 hover:text-blue-700 whitespace-nowrap">Notifikasi</a>
        </div>
    </div>

    {{-- CONTENT --}}
    <div class="bg-[#F3F4F4]">
        <div class="max-w-[1200px] mx-auto px-6 py-8 grid grid-cols-1 md:grid-cols-[1fr_300px] gap-8 ">

            {{-- Kolom kiri --}}
            <div class="flex flex-col gap-6">
                {{-- Informasi Profil --}}
                <div class="bg-white border border-gray-200 rounded-xl p-6">

                    <!-- Header -->
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex items-center justify-center w-10 h-10 rounded-md bg-blue-100">

                            <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                                <path fill="rgb(29, 67, 216)"
                                    d="M470.5 463.6C451.4 416.9 405.5 384 352 384L288 384C234.5 384 188.6 416.9 169.5 463.6C133.9 426.3 112 375.7 112 320C112 205.1 205.1 112 320 112C434.9 112 528 205.1 528 320C528 375.7 506.1 426.2 470.5 463.6zM430.4 496.3C398.4 516.4 360.6 528 320 528C279.4 528 241.6 516.4 209.5 496.3C216.8 459.6 249.2 432 288 432L352 432C390.8 432 423.2 459.6 430.5 496.3zM320 576C461.4 576 576 461.4 576 320C576 178.6 461.4 64 320 64C178.6 64 64 178.6 64 320C64 461.4 178.6 576 320 576zM320 304C297.9 304 280 286.1 280 264C280 241.9 297.9 224 320 224C342.1 224 360 241.9 360 264C360 286.1 342.1 304 320 304zM232 264C232 312.6 271.4 352 320 352C368.6 352 408 312.6 408 264C408 215.4 368.6 176 320 176C271.4 176 232 215.4 232 264z" />
                            </svg>
                        </div>

                        <h2 class="text-base font-medium uppercase text-slate-900">
                            Informasi Pribadi & Akademik
                        </h2>
                    </div>


                    <!-- Content -->
                    <div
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
                    </div>
                </div>

                {{-- Dokumen Pendukung --}}
                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <!-- Header -->
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex items-center justify-center w-10 h-10 rounded-md bg-blue-100">
                            <!-- Icon (Heroicon) -->
                            <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                                <path fill="rgb(29, 67, 216)"
                                    d="M336 496L160 496C151.2 496 144 488.8 144 480L144 160C144 151.2 151.2 144 160 144L480 144C488.8 144 496 151.2 496 160L496 336L408 336C368.2 336 336 368.2 336 408L336 496zM476.1 384L384 476.1L384 408C384 394.7 394.7 384 408 384L476.1 384zM96 480C96 515.3 124.7 544 160 544L357.5 544C374.5 544 390.8 537.3 402.8 525.3L525.3 402.7C537.3 390.7 544 374.4 544 357.4L544 160C544 124.7 515.3 96 480 96L160 96C124.7 96 96 124.7 96 160L96 480z" />
                            </svg>
                        </div>

                        <h2 class="text-base font-medium uppercase text-slate-900">
                            Dokumen Pendukung
                        </h2>
                    </div>


                    <div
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
                </div>

                {{-- Keahlian --}}
                <div class="bg-white border border-gray-200 rounded-xl p-6 ">
                    <!-- Header -->
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex items-center justify-center w-10 h-10 rounded-md bg-blue-100">
                            <!-- Icon (Heroicon) -->
                            <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                                <path fill="rgb(29, 67, 216)"
                                    d="M102.8 57.3C108.2 51.9 116.6 51.1 123 55.3L241.9 134.5C250.8 140.4 256.1 150.4 256.1 161.1L256.1 210.7L346.9 301.5C380.2 286.5 420.8 292.6 448.1 320L574.2 446.1C592.9 464.8 592.9 495.2 574.2 514L514.1 574.1C495.4 592.8 465 592.8 446.2 574.1L320.1 448C292.7 420.6 286.6 380.1 301.6 346.8L210.8 256L161.2 256C150.5 256 140.5 250.7 134.6 241.8L55.4 122.9C51.2 116.6 52 108.1 57.4 102.7L102.8 57.3zM247.8 360.8C241.5 397.7 250.1 436.7 274 468L179.1 563C151 591.1 105.4 591.1 77.3 563C49.2 534.9 49.2 489.3 77.3 461.2L212.7 325.7L247.9 360.8zM416.1 64C436.2 64 455.5 67.7 473.2 74.5C483.2 78.3 485 91 477.5 98.6L420.8 155.3C417.8 158.3 416.1 162.4 416.1 166.6L416.1 208C416.1 216.8 423.3 224 432.1 224L473.5 224C477.7 224 481.8 222.3 484.8 219.3L541.5 162.6C549.1 155.1 561.8 156.9 565.6 166.9C572.4 184.6 576.1 203.9 576.1 224C576.1 267.2 558.9 306.3 531.1 335.1L482 286C448.9 253 403.5 240.3 360.9 247.6L304.1 190.8L304.1 161.1L303.9 156.1C303.1 143.7 299.5 131.8 293.4 121.2C322.8 86.2 366.8 64 416.1 63.9z" />
                            </svg>
                        </div>

                        <h2 class="text-base font-medium uppercase text-slate-900">
                            KEAHLIAN MAHASISWA
                        </h2>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        @php
                            $skillsList = $profile->skills ?? [];
                            if (is_string($skillsList)) {
                                $skillsList = json_decode($skillsList, true) ?? [];
                            }
                        @endphp
                        @if(is_array($skillsList) && count($skillsList) > 0)
                            @foreach($skillsList as $skill)
                                <span
                                    class="px-3.5 py-2 bg-blue-50 text-blue-700 text-sm font-medium rounded-lg border border-blue-300">{{ $skill }}</span>
                            @endforeach
                        @else
                            <span class="text-sm text-gray-400 italic">Belum ada skill yang ditambahkan.</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Kolom kanan (sidebar) --}}
            <div class="flex flex-col gap-5">

                {{-- Status Magang --}}
                <!-- <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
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
                        </div> -->

                {{-- Dosen Pembimbing --}}
                <!-- <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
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
                        </div> -->

                {{-- Tempat Magang --}}
                <!-- <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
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
                        </div> -->

                {{-- Logout --}}
                <form method="POST" action="{{ route('logout') }}">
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
                </form>

            </div>
        </div>
    </div>

@endsection