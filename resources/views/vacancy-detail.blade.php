@extends('layouts.main')

@php
    $positionNames = array_values(array_filter(array_map(
        fn($p) => is_array($p) ? ($p['name'] ?? '') : $p,
        $vacancy->position ?? []
    )));
    $positionTitle = implode(', ', $positionNames) ?: 'Open Position';
    $isOpen = $vacancy->is_active && $vacancy->end_date >= now()->startOfDay();
@endphp

@section('title', $positionTitle . ' — ' . $vacancy->company_name . ' | MAGANGIN')

@section('content')
    <div class="min-h-screen bg-slate-50 pb-14 text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">
        <div class="mx-auto max-w-7xl px-6 pt-6">
            {{-- Page Header --}}
            <section class="relative overflow-hidden py-8">
                <div
                    class="absolute inset-0 opacity-[0.42] [background-image:linear-gradient(#dbeafe_1px,transparent_1px),linear-gradient(90deg,#dbeafe_1px,transparent_1px)] [background-size:28px_28px]">
                </div>
                <div class="absolute inset-0 bg-gradient-to-r from-slate-50 via-slate-50/95 to-slate-50/70"></div>

                <div class="relative z-10 grid gap-8 lg:grid-cols-[1fr_340px] lg:items-end">
                    <div>
                        <nav class="mb-5 flex flex-wrap items-center gap-2 text-sm" aria-label="Breadcrumb">
                            <a href="{{ route('home') }}"
                                class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1.5 font-medium text-slate-600 ring-1 ring-slate-200 transition hover:text-blue-700 hover:ring-blue-200 no-underline">
                                <i class="ti ti-home text-base"></i>
                                Beranda
                            </a>
                            <span class="text-slate-300">
                                <i class="ti ti-chevron-right text-sm"></i>
                            </span>
                            <a href="{{ route('lowongan.index') }}"
                                class="inline-flex items-center rounded-full bg-white px-3 py-1.5 font-medium text-slate-600 ring-1 ring-slate-200 transition hover:text-blue-700 hover:ring-blue-200 no-underline">
                                Lowongan Magang
                            </a>
                            <span class="text-slate-300">
                                <i class="ti ti-chevron-right text-sm"></i>
                            </span>
                            <span
                                class="inline-flex max-w-[220px] truncate rounded-full bg-blue-50 px-3 py-1.5 font-semibold text-blue-700 ring-1 ring-blue-100">
                                Detail Lowongan
                            </span>
                        </nav>

                        <div class="mb-4 flex flex-wrap items-center gap-2">
                            @if($isOpen)
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-100">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Lowongan Aktif
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700 ring-1 ring-red-100">
                                    <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                    Ditutup
                                </span>
                            @endif
                            <span class="text-xs font-medium text-slate-500">
                                Batas lamar {{ $vacancy->end_date->format('d M Y') }}
                            </span>
                        </div>

                        <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">{{ $vacancy->company_name }}
                        </p>
                        <h1 class="mt-3 max-w-4xl text-3xl font-semibold tracking-tight text-slate-950 md:text-4xl">
                            {{ $positionTitle }}
                        </h1>
                        <p class="mt-4 max-w-2xl text-base leading-7 text-slate-600">
                            Tinjau detail penempatan, kuota, tenggat pendaftaran, dan kesiapan profil sebelum mengajukan
                            lamaran magang.
                        </p>
                    </div>

                    <div class="hidden rounded-2xl bg-blue-700 p-5 text-white lg:block">
                        <div class="flex items-center justify-between">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/15">
                                <i class="ti ti-briefcase text-2xl"></i>
                            </div>
                            <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold">Detail Akademik</span>
                        </div>
                        <div class="mt-8 grid gap-3">
                            <div class="rounded-xl bg-white/12 p-3">
                                <p class="text-xs text-blue-100">Kuota</p>
                                <p class="mt-1 text-sm font-semibold">{{ $vacancy->quota }} Mahasiswa</p>
                            </div>
                            <div class="rounded-xl bg-white/12 p-3">
                                <p class="text-xs text-blue-100">Lokasi</p>
                                <p class="mt-1 text-sm font-semibold">{{ $vacancy->mitra->address ?? 'Belum ditentukan' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Notification --}}
            @if (session('success'))
                <div
                    class="mt-5 mb-6 flex items-start gap-3 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 ring-1 ring-emerald-200">
                    <i class="ti ti-circle-check mt-0.5 text-lg"></i>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div
                    class="mt-5 mb-6 flex items-start gap-3 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-800 ring-1 ring-red-200">
                    <i class="ti ti-alert-circle mt-0.5 text-lg"></i>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-[1fr_360px] lg:items-start mt-10">
                {{-- Main Content --}}
                <main class="space-y-6">
                    <section class="rounded-2xl bg-white p-6 ring-1 ring-slate-200">
                        <div class="grid gap-4 sm:grid-cols-3">
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <div
                                    class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    <i class="ti ti-map-pin text-blue-700"></i>
                                    Lokasi
                                </div>
                                <p class="mt-2 text-sm font-semibold text-slate-900">{{ $vacancy->mitra->address ?? '-' }}</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <div
                                    class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    <i class="ti ti-users text-blue-700"></i>
                                    Kuota
                                </div>
                                <p class="mt-2 text-sm font-semibold text-slate-900">{{ $vacancy->quota }} orang</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <div
                                    class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    <i class="ti ti-calendar text-blue-700"></i>
                                    Ditambahkan
                                </div>
                                <p class="mt-2 text-sm font-semibold text-slate-900">
                                    {{ $vacancy->created_at->format('d M Y') }}</p>
                            </div>
                        </div>

                        @if(count($positionNames) > 0)
                            <div class="mt-6">
                                <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-400">Posisi tersedia</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($positionNames as $pos)
                                        <span
                                            class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700 ring-1 ring-blue-100">
                                            {{ $pos }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </section>

                    <section class="rounded-2xl bg-white p-6 ring-1 ring-slate-200">
                        <div class="mb-5 flex items-start gap-3">
                            <div
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                                <i class="ti ti-file-description text-xl"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-semibold text-slate-950">Deskripsi Lowongan</h2>
                                <p class="mt-1 text-sm leading-6 text-slate-500">Informasi tanggung jawab, kebutuhan, dan
                                    ketentuan posisi magang.</p>
                            </div>
                        </div>
                        <div
                            class="text-sm leading-7 text-slate-600 [&_p]:mb-4 last:[&_p]:mb-0 [&_ul]:mb-4 [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:mb-4 [&_ol]:list-decimal [&_ol]:pl-5 [&_li]:mb-1 [&_strong]:font-semibold [&_b]:font-semibold [&_a]:text-blue-700 hover:[&_a]:text-blue-800 [&_a]:underline">
                            {!! $vacancy->description !!}
                        </div>
                    </section>
                </main>

                {{-- Right Menu --}}
                <aside class="space-y-5 lg:sticky lg:top-24">
                    <section class="rounded-2xl bg-white p-5 ring-1 ring-slate-200">
                        <h2 class="text-sm font-semibold text-slate-950">Ajukan Lamaran</h2>
                        <p class="mt-1 text-xs leading-5 text-slate-500">Pastikan profil dan dokumen sudah siap sebelum
                            mendaftar.</p>

                        <div class="mt-5">
                            @auth
                                @if(auth()->user()->role === 'student')
                                    @if($hasApplied)
                                        <div class="rounded-xl bg-emerald-50 p-4 text-emerald-800 ring-1 ring-emerald-200">
                                            <p class="text-sm font-semibold">Lamaran Terkirim</p>
                                            <p class="mt-1 text-xs leading-5 text-emerald-700">Pantau statusnya melalui halaman
                                                profil.</p>
                                        </div>
                                        <a href="{{ route('profile.show', ['tab' => 'status']) }}"
                                            class="mt-3 inline-flex w-full items-center justify-center rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 no-underline">
                                            Lihat Status
                                        </a>
                                    @elseif($existingApp)
                                        <div class="rounded-xl bg-amber-50 p-4 text-amber-800 ring-1 ring-amber-200">
                                            <p class="text-sm font-semibold">Lamaran Sedang Diproses</p>
                                            <p class="mt-1 text-xs leading-5 text-amber-700">Anda masih memiliki lamaran aktif
                                                di tempat lain.</p>
                                        </div>
                                    @elseif(!$isOpen)
                                        <div class="rounded-xl bg-slate-100 p-4 text-slate-600">
                                            <p class="text-sm font-semibold">Lowongan Ditutup</p>
                                            <p class="mt-1 text-xs leading-5">Pendaftaran untuk lowongan ini sudah tidak aktif.</p>
                                        </div>
                                    @else
                                        <form action="{{ route('vacancies.apply', $vacancy) }}" method="POST" class="space-y-3">
                                            @csrf
                                            @if(count($positionNames) > 0)
                                                <div>
                                                    <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-400">
                                                        Pilih posisi
                                                    </label>
                                                    <select name="position" required
                                                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
                                                        <option value="" disabled selected>-- Pilih Posisi --</option>
                                                        @foreach($positionNames as $posName)
                                                            <option value="{{ $posName }}">{{ $posName }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('position')
                                                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            @endif
                                            <button type="submit" id="btn-apply"
                                                class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800">
                                                <i class="ti ti-send text-base"></i>
                                                Lamar Sekarang
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            @else
                                <a href="{{ route('login') }}"
                                    class="inline-flex w-full items-center justify-center rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 no-underline">
                                    Login untuk Melamar
                                </a>
                            @endauth
                        </div>
                    </section>

                    @auth
                        @if(auth()->user()->role === 'student')
                            @php
                                $p = $profile;
                                $isPersonalOk = $p && !empty($p->full_name) && !empty($p->nim) && !empty($p->email) && !empty($p->no_hp) && !empty($p->program_studi) && !empty($p->kelas) && !empty($p->angkatan);
                                $isDocsOk = $p && !empty($p->cv_path) && !empty($p->khs_path);
                                $isSkillsOk = $p && !empty($p->skills) && is_array($p->skills) && count($p->skills) > 0;
                                $isPortoOk = $p && !empty($p->portofolio_url);
                                $isAllOk = $isPersonalOk && $isDocsOk && $isSkillsOk && $isPortoOk;
                                $checks = [
                                    'Data Pribadi' => $isPersonalOk,
                                    'Dokumen CV & KHS' => $isDocsOk,
                                    'Keahlian' => $isSkillsOk,
                                    'Portofolio' => $isPortoOk,
                                ];
                            @endphp

                            <section class="rounded-2xl bg-white p-5 ring-1 ring-slate-200">
                                <div class="flex items-center gap-3">
                                    @if($p && $p->photo_path)
                                        <img src="{{ Storage::url($p->photo_path) }}" alt="Foto {{ $p->full_name }}"
                                            class="h-12 w-12 rounded-xl object-cover">
                                    @else
                                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                                            <i class="ti ti-user text-xl"></i>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-950">
                                            {{ $p?->full_name ?? auth()->user()->username }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $p?->nim ?? '-' }}</p>
                                    </div>
                                </div>

                                <div class="mt-5 space-y-2">
                                    @foreach($checks as $label => $ok)
                                        <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 px-3 py-2">
                                            <span class="text-xs font-medium text-slate-600">{{ $label }}</span>
                                            <span
                                                class="inline-flex items-center gap-1 text-xs font-semibold {{ $ok ? 'text-emerald-700' : 'text-red-600' }}">
                                                <i class="ti {{ $ok ? 'ti-check' : 'ti-x' }} text-sm"></i>
                                                {{ $ok ? 'Lengkap' : 'Belum' }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>

                                @if(!$isAllOk)
                                    <div class="mt-4 rounded-xl bg-amber-50 p-3 text-xs leading-5 text-amber-700 ring-1 ring-amber-200">
                                        Lengkapi profil agar proses melamar dapat berjalan lancar.
                                    </div>
                                    <a href="{{ route('profile.edit') }}"
                                        class="mt-3 inline-flex w-full items-center justify-center rounded-lg border border-blue-200 bg-blue-50 px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-700 hover:text-white no-underline">
                                        Lengkapi Profil
                                    </a>
                                @endif
                            </section>

                            @if($p && !empty($p->skills) && is_array($p->skills) && count($p->skills) > 0)
                                <section class="rounded-2xl bg-white p-5 ring-1 ring-slate-200">
                                    <h2 class="text-sm font-semibold text-slate-950">Keahlian Saya</h2>
                                    <div class="mt-3 flex flex-wrap gap-2">
                                        @foreach($p->skills as $skill)
                                            <span
                                                class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700">{{ $skill }}</span>
                                        @endforeach
                                    </div>
                                </section>
                            @endif
                        @endif
                    @else
                        <section class="rounded-2xl bg-white p-5 text-center ring-1 ring-slate-200">
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                                <i class="ti ti-user text-xl"></i>
                            </div>
                            <p class="mt-4 text-sm font-semibold text-slate-950">Belum Login</p>
                            <p class="mt-1 text-xs leading-5 text-slate-500">Login untuk melihat kesiapan profil dan mengajukan
                                lamaran.</p>
                        </section>
                    @endauth
                </aside>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>lucide.createIcons();</script>
@endpush