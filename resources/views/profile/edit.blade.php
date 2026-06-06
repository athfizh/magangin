@extends('layouts.main')

@section('title', 'Edit Profil — MAGANGIN')

@section('content')
    @php
        $initials = strtoupper(substr(auth()->user()->username ?? 'MG', 0, 2));
        $profilePhoto = ($profile && $profile->photo_path) ? Storage::url($profile->photo_path) : null;
        $readonlyFieldClass = 'px-4 py-3 border border-gray-200 rounded-lg bg-gray-50 text-sm text-slate-800 font-medium cursor-not-allowed';
        $inputClass = 'w-full px-4 py-3 text-sm border border-gray-200 rounded-lg bg-white text-gray-900 outline-none transition-all hover:border-gray-300 focus:border-blue-700 focus:shadow-[0_0_0_3px_rgba(29,78,216,0.10)]';
        $sectionNav = [
            ['label' => 'Foto', 'href' => '#foto-profil'],
            ['label' => 'Akademik', 'href' => '#data-akademik'],
            ['label' => 'Kontak', 'href' => '#kontak'],
            ['label' => 'Tanda tangan', 'href' => '#tanda-tangan'],
            ['label' => 'Keahlian', 'href' => '#keahlian'],
            ['label' => 'Dokumen', 'href' => '#dokumen'],
            ['label' => 'Portofolio', 'href' => '#portofolio'],
        ];
    @endphp

    <div class="min-h-screen bg-slate-50 pb-12 pt-6 text-gray-900 font-['Plus_Jakarta_Sans',sans-serif]">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Page Header --}}
            <div
                class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white px-5 py-6 shadow-sm sm:px-7 lg:px-8">
                <div
                    class="absolute inset-0 opacity-[0.35] [background-image:linear-gradient(#dbeafe_1px,transparent_1px),linear-gradient(90deg,#dbeafe_1px,transparent_1px)] [background-size:28px_28px]">
                </div>
                <div class="absolute right-0 top-0 h-40 w-40 rounded-full bg-blue-100 blur-3xl"></div>

                <div class="relative z-10 flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <nav class="mb-4 flex items-center gap-2 text-sm text-slate-500" aria-label="Breadcrumb">
                            <a href="{{ route('profile.show') }}"
                                class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1.5 font-medium text-slate-600 transition hover:border-blue-200 hover:text-blue-700">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m15 18-6-6 6-6" />
                                </svg>
                                Profil
                            </a>
                            <span>/</span>
                            <span class="font-medium text-slate-900">Edit Profil</span>
                        </nav>
                        <p
                            class="mb-3 inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-blue-700 ring-1 ring-blue-100">
                            Profil Mahasiswa
                        </p>
                        <h1 class="text-2xl font-semibold tracking-tight text-slate-950 sm:text-3xl">Perbarui Data Profil
                        </h1>
                        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                            Lengkapi identitas akademik, kontak, dokumen, dan tautan profesional untuk kebutuhan
                            administrasi magang.
                        </p>
                    </div>

                   
                </div>
            </div>

            @if(session('success'))
                <div class="mt-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium leading-6 text-emerald-800"
                    role="alert">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mt-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm leading-6 text-red-900"
                    role="alert">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v3.75m0 3.75h.008v.008H12v-.008Z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 3.75 2.25 20.25h19.5L12 3.75Z" />
                    </svg>
                    <div>
                        <p class="font-semibold">Terdapat kesalahan pada data yang dikirim.</p>
                        <ul class="mt-1 list-disc pl-4">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="editProfileForm"
                novalidate class="mt-8 grid gap-6 lg:grid-cols-[280px_1fr]">
                @csrf
                @method('PUT')

                {{-- Sidebar --}}
                <aside class="lg:sticky lg:top-24 lg:self-start">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center gap-4 border-b border-slate-100 pb-5">
                            <div
                                class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-blue-700 text-base font-semibold text-white">
                                @if($profilePhoto)
                                    <img src="{{ $profilePhoto }}" alt="Foto profil saat ini" class="h-full w-full object-cover">
                                @else
                                    {{ $initials }}
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-950">{{ $profile->full_name ?? '-' }}</p>
                                <p class="mt-1 truncate text-xs text-slate-500">{{ $profile->program_studi ?? 'Program studi' }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-5">
                            <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-400">Kelompok data</p>
                            <div class="grid gap-1.5">
                                @foreach($sectionNav as $item)
                                    <a href="{{ $item['href'] }}"
                                        class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-blue-50 hover:text-blue-700">
                                        {{ $item['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-6 rounded-xl border border-blue-100 bg-blue-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-blue-700">Status Dokumen</p>
                            <div class="mt-3 grid gap-2 text-sm text-slate-700">
                                <div class="flex items-center justify-between gap-3">
                                    <span>CV</span>
                                    <span class="font-semibold text-slate-950">{{ ($profile && $profile->cv_path) ? 'Ada' : 'Kosong' }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <span>KHS</span>
                                    <span class="font-semibold text-slate-950">{{ ($profile && $profile->khs_path) ? 'Ada' : 'Kosong' }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <span>Tanda tangan</span>
                                    <span
                                        class="font-semibold text-slate-950">{{ ($profile && $profile->signature_path) ? 'Ada' : 'Kosong' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>

                <main class="space-y-6">
                    {{-- Foto Profil --}}
                    <section id="foto-profil" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <div class="mb-5 flex items-start gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3Z" />
                                    <circle cx="12" cy="13" r="3" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-base font-semibold text-slate-950">Foto Profil</h2>
                                <p class="mt-1 text-sm leading-6 text-slate-500">Gunakan foto formal dengan rasio persegi
                                    untuk kebutuhan identifikasi akademik.</p>
                            </div>
                        </div>

                        <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                            <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-blue-50 text-2xl font-semibold text-blue-700 ring-1 ring-blue-100"
                                id="avatarPreview" aria-label="Preview foto profil">
                                @if($profilePhoto)
                                    <img src="{{ $profilePhoto }}" alt="Foto profil saat ini" class="h-full w-full object-cover">
                                @else
                                    {{ $initials }}
                                @endif
                            </div>
                            <div class="flex-1">
                                <div class="flex flex-col gap-3 sm:flex-row">
                                    <button type="button"
                                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-100"
                                        onclick="document.getElementById('fotoProfilInput').click()"
                                        aria-label="Upload foto profil baru">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path d="M12 3v12" />
                                            <path d="m17 8-5-5-5 5" />
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                        </svg>
                                        Upload foto baru
                                    </button>
                                    <button type="button"
                                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50"
                                        id="deletePhotoBtn" aria-label="Hapus foto profil">
                                        Hapus foto
                                    </button>
                                </div>
                                <p class="mt-3 text-xs leading-5 text-slate-500">Format JPG, PNG, atau WEBP. Ukuran maksimum
                                    2 MB.</p>
                            </div>
                        </div>

                        <input type="file" id="fotoProfilInput" name="photo_path" accept="image/jpeg,image/png,image/webp"
                            class="hidden" aria-label="Pilih foto profil">
                        <input type="hidden" name="hapus_foto" id="hapusFotoFlag" value="0">
                        @error('photo_path') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                    </section>

                    {{-- Informasi Akademik --}}
                    <section id="data-akademik" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <div class="mb-5 flex items-start gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M22 10 12 5 2 10l10 5 10-5Z" />
                                    <path d="M6 12v5c3 2 9 2 12 0v-5" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-base font-semibold text-slate-950">Informasi Pribadi & Akademik</h2>
                                <p class="mt-1 text-sm leading-6 text-slate-500">Data inti mahasiswa untuk sinkronisasi
                                    administrasi jurusan.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Nama Lengkap</label>
                                <div class="{{ $readonlyFieldClass }}">{{ $profile->full_name ?? '-' }}</div>
                                @error('full_name') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">NIM</label>
                                <div class="{{ $readonlyFieldClass }}">{{ $profile->nim ?? '-' }}</div>
                                @error('nim') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Program Studi</label>
                                @if($isStudent)
                                    <div class="{{ $readonlyFieldClass }}">{{ $profile->program_studi ?? '-' }}</div>
                                @else
                                    <input class="{{ $inputClass }} @error('program_studi') border-red-500 @enderror"
                                        name="program_studi" type="text"
                                        value="{{ old('program_studi', $profile->program_studi ?? '') }}">
                                @endif
                                @error('program_studi') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Kelas</label>
                                @if($isStudent)
                                    <div class="{{ $readonlyFieldClass }}">{{ $profile->kelas ?? '-' }}</div>
                                @else
                                    <input class="{{ $inputClass }} @error('kelas') border-red-500 @enderror" name="kelas"
                                        type="text" value="{{ old('kelas', $profile->kelas ?? '') }}">
                                @endif
                                @error('kelas') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Angkatan</label>
                                @if($isStudent)
                                    <div class="{{ $readonlyFieldClass }}">{{ $profile->angkatan ?? '-' }}</div>
                                @else
                                    <input class="{{ $inputClass }} @error('angkatan') border-red-500 @enderror"
                                        name="angkatan" type="number" placeholder="Contoh: 2022"
                                        value="{{ old('angkatan', $profile->angkatan ?? '') }}">
                                @endif
                                @error('angkatan') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Semester Saat Ini</label>
                                <div class="{{ $readonlyFieldClass }}">{{ $profile->semester ?? '-' }} (Dihitung otomatis)
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Kontak --}}
                    <section id="kontak" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <div class="mb-5 flex items-start gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.8 19.8 0 0 1 3.08 5.18 2 2 0 0 1 5 3h3a2 2 0 0 1 2 1.72c.12.9.33 1.77.63 2.6a2 2 0 0 1-.45 2.11L9.09 10.9a16 16 0 0 0 5 5l1.47-1.09a2 2 0 0 1 2.11-.45c.83.3 1.7.51 2.6.63A2 2 0 0 1 22 16.92Z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-base font-semibold text-slate-950">Informasi Kontak</h2>
                                <p class="mt-1 text-sm leading-6 text-slate-500">Alamat kontak yang dapat digunakan oleh
                                    koordinator, dosen, dan mitra.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700" for="fieldEmail">Email</label>
                                <input class="{{ $inputClass }} @error('email') border-red-500 @enderror" id="fieldEmail"
                                    name="email" type="email" value="{{ old('email', $profile->email ?? '') }}"
                                    placeholder="nama@email.com">
                                @error('email') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700" for="fieldWa">Nomor WhatsApp /
                                    HP</label>
                                <input class="{{ $inputClass }} @error('no_hp') border-red-500 @enderror" id="fieldWa"
                                    name="no_hp" type="tel" value="{{ old('no_hp', $profile->no_hp ?? '') }}"
                                    placeholder="08xxxxxxxxxxx">
                                @error('no_hp') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </section>

                    {{-- Tanda Tangan --}}
                    <section id="tanda-tangan" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <div class="mb-5 flex items-start gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 20h9" />
                                    <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5Z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-base font-semibold text-slate-950">Tanda Tangan Digital</h2>
                                <p class="mt-1 text-sm leading-6 text-slate-500">Opsional saat edit profil, tetapi berguna
                                    untuk kebutuhan dokumen logbook.</p>
                            </div>
                        </div>

                        <div class="grid gap-5 lg:grid-cols-[280px_1fr]">
                            <div
                                class="flex h-36 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50"
                                id="signaturePreview">
                                <span class="text-sm text-slate-500 {{ ($profile && $profile->signature_path) ? 'hidden' : '' }}"
                                    id="signaturePlaceholder">Belum ada tanda tangan</span>
                                <img id="signaturePreviewImg"
                                    src="{{ ($profile && $profile->signature_path) ? Storage::url($profile->signature_path) : '' }}"
                                    alt="Tanda tangan"
                                    class="{{ ($profile && $profile->signature_path) ? '' : 'hidden' }} h-full w-full object-contain p-4">
                            </div>
                            <div class="flex flex-col justify-center">
                                <button type="button" id="openSignatureModal"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-blue-200 bg-blue-50 px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-100 sm:w-fit">
                                    Buat / Perbarui Tanda Tangan
                                </button>
                                <p class="mt-3 text-xs leading-5 text-slate-500">Area tanda tangan akan terbuka dalam modal
                                    dan disimpan sebagai gambar pada profil.</p>
                            </div>
                        </div>

                        <input type="hidden" name="signature_data" id="signatureData">
                    </section>

                    {{-- Signature Modal --}}
                    <div id="signatureModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/70 p-4">
                        <div class="w-full max-w-xl overflow-hidden rounded-2xl bg-white shadow-2xl">
                            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                                <div>
                                    <h3 class="text-base font-semibold text-slate-950">Tanda Tangan Digital</h3>
                                    <p class="mt-1 text-xs text-slate-500">Gunakan mouse atau jari pada area berikut.</p>
                                </div>
                                <button type="button" id="closeSignatureModal"
                                    class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M18 6 6 18" />
                                        <path d="m6 6 12 12" />
                                    </svg>
                                </button>
                            </div>

                            <div class="px-6 py-5">
                                <div class="relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                                    <canvas id="signatureCanvas" class="w-full touch-none cursor-crosshair"
                                        height="180"></canvas>
                                </div>
                            </div>

                            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                                <button type="button" id="clearCanvasBtn"
                                    class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                                    Ulangi
                                </button>
                                <div class="flex flex-col gap-2 sm:flex-row">
                                    <button type="button" id="cancelSignatureModal"
                                        class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                                        Batal
                                    </button>
                                    <button type="button" id="saveSignatureBtn"
                                        class="rounded-lg bg-blue-700 px-5 py-2 text-sm font-semibold text-white transition hover:bg-blue-800">
                                        Simpan Tanda Tangan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Keahlian --}}
                    <section id="keahlian" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <div class="mb-5 flex items-start gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 2v20" />
                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-base font-semibold text-slate-950">Keahlian</h2>
                                <p class="mt-1 text-sm leading-6 text-slate-500">Tambahkan keterampilan teknis maupun
                                    profesional yang relevan dengan pendaftaran magang.</p>
                            </div>
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <div class="mb-3 flex flex-wrap gap-2" id="skillsContainer">
                                {{-- Badges will be rendered here by JS --}}
                            </div>

                            <div class="flex flex-col gap-2 sm:flex-row">
                                <input type="text" id="skillInput"
                                    class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 outline-none transition-all focus:border-blue-700 focus:shadow-[0_0_0_3px_rgba(29,78,216,0.10)]"
                                    placeholder="Contoh: Laravel, Data Analysis, UI Design">
                                <button type="button" id="addSkillBtn"
                                    class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                                    Tambah
                                </button>
                            </div>
                            <p class="mt-2 text-xs text-slate-500">Tekan Enter atau tombol Tambah untuk memasukkan skill.</p>
                            <div id="hiddenSkillsContainer"></div>
                            @error('skills') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </section>

                    {{-- Dokumen --}}
                    <section id="dokumen" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <div class="mb-5 flex items-start gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" />
                                    <path d="M14 2v6h6" />
                                    <path d="M8 13h8" />
                                    <path d="M8 17h5" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-base font-semibold text-slate-950">Dokumen Magang</h2>
                                <p class="mt-1 text-sm leading-6 text-slate-500">Unggah dokumen pendukung dalam format
                                    yang sesuai untuk proses seleksi dan verifikasi.</p>
                            </div>
                        </div>

                        <div class="grid gap-5 xl:grid-cols-2">
                            <div class="rounded-xl border border-slate-200 p-4">
                                <div class="mb-3 flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-950">CV ATS</p>
                                        <p class="mt-1 text-xs text-slate-500">PDF, maksimum 5 MB.</p>
                                    </div>
                                    <span
                                        class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ ($profile && $profile->cv_path) ? 'Terunggah' : 'Kosong' }}</span>
                                </div>

                                @if($profile && $profile->cv_path)
                                    <div class="mb-3 flex flex-wrap items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-800"
                                        id="cvExisting">
                                        <svg class="h-4 w-4 shrink-0 text-slate-500" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-.99-2.386l-5.745-5.745A3.375 3.375 0 0 0 10.39 2.5H6.75A2.25 2.25 0 0 0 4.5 4.75v14.5a2.25 2.25 0 0 0 2.25 2.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-5Z" />
                                        </svg>
                                        <span class="min-w-0 flex-1 truncate font-medium">{{ basename($profile->cv_path) }}</span>
                                        <a href="{{ Storage::url($profile->cv_path) }}" target="_blank" rel="noopener noreferrer"
                                            class="rounded-md px-2.5 py-1 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">Lihat</a>
                                        <button type="button"
                                            class="rounded-md border border-slate-300 bg-white px-2.5 py-1 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                                            onclick="document.getElementById('cvInput').click()">Ganti</button>
                                    </div>
                                @endif

                                <div class="@if($profile && $profile->cv_path) hidden @endif cursor-pointer rounded-xl border-2 border-dashed border-slate-200 bg-slate-50 p-6 text-center transition hover:border-blue-400 hover:bg-blue-50"
                                    id="cvDropzone" onclick="document.getElementById('cvInput').click()" role="button"
                                    tabindex="0" aria-label="Upload CV ATS" onkeydown="if(event.key==='Enter')this.click()">
                                    <div class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-lg bg-white text-blue-700 shadow-sm">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 16.5V9.75m0 0 3 3m-3-3-3 3M4.5 19.5h15" />
                                        </svg>
                                    </div>
                                    <div class="text-sm font-semibold text-slate-950" id="cvLabel">Upload CV ATS</div>
                                    <div class="mt-1 text-xs text-slate-500" id="cvSub">PDF, maks. 5 MB</div>
                                </div>
                                <input type="file" id="cvInput" name="cv_path" accept=".pdf" class="hidden"
                                    aria-label="Pilih file CV ATS">
                                @error('cv_path') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div class="rounded-xl border border-slate-200 p-4">
                                <div class="mb-3 flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-950">KHS</p>
                                        <p class="mt-1 text-xs text-slate-500">PDF/JPG/PNG, maksimum 5 MB.</p>
                                    </div>
                                    <span
                                        class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ ($profile && $profile->khs_path) ? 'Terunggah' : 'Kosong' }}</span>
                                </div>

                                @if($profile && $profile->khs_path)
                                    <div class="mb-3 flex flex-wrap items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-800"
                                        id="khsExisting">
                                        <svg class="h-4 w-4 shrink-0 text-slate-500" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-.99-2.386l-5.745-5.745A3.375 3.375 0 0 0 10.39 2.5H6.75A2.25 2.25 0 0 0 4.5 4.75v14.5a2.25 2.25 0 0 0 2.25 2.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-5Z" />
                                        </svg>
                                        <span class="min-w-0 flex-1 truncate font-medium">{{ basename($profile->khs_path) }}</span>
                                        <a href="{{ Storage::url($profile->khs_path) }}" target="_blank" rel="noopener noreferrer"
                                            class="rounded-md px-2.5 py-1 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">Lihat</a>
                                        <button type="button"
                                            class="rounded-md border border-slate-300 bg-white px-2.5 py-1 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                                            onclick="document.getElementById('khsInput').click()">Ganti</button>
                                    </div>
                                @endif

                                <div class="@if($profile && $profile->khs_path) hidden @endif cursor-pointer rounded-xl border-2 border-dashed border-slate-200 bg-slate-50 p-6 text-center transition hover:border-blue-400 hover:bg-blue-50"
                                    id="khsDropzone" onclick="document.getElementById('khsInput').click()" role="button"
                                    tabindex="0" aria-label="Upload KHS" onkeydown="if(event.key==='Enter')this.click()">
                                    <div class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-lg bg-white text-blue-700 shadow-sm">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 16.5V9.75m0 0 3 3m-3-3-3 3M4.5 19.5h15" />
                                        </svg>
                                    </div>
                                    <div class="text-sm font-semibold text-slate-950" id="khsLabel">Upload KHS terbaru</div>
                                    <div class="mt-1 text-xs text-slate-500" id="khsSub">PDF/JPG/PNG, maks. 5 MB</div>
                                </div>
                                <input type="file" id="khsInput" name="khs_path" accept=".pdf,image/jpeg,image/png"
                                    class="hidden" aria-label="Pilih file KHS">
                                @error('khs_path') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </section>

                    {{-- Portofolio --}}
                    <section id="portofolio" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <div class="mb-5 flex items-start gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-base font-semibold text-slate-950">Portofolio & Tautan Profesional</h2>
                                <p class="mt-1 text-sm leading-6 text-slate-500">Kelompokkan tautan pekerjaan, karya, dan
                                    profil sosial profesional mahasiswa.</p>
                            </div>
                        </div>

                        <div class="grid gap-5">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700" for="fieldPorto">Link
                                    Portofolio</label>
                                <input class="{{ $inputClass }} @error('portofolio_url') border-red-500 @enderror"
                                    id="fieldPorto" name="portofolio_url" type="url"
                                    placeholder="https://portofolio.com atau https://notion.so/username"
                                    value="{{ old('portofolio_url', $profile->portofolio_url ?? '') }}"
                                    aria-label="Link portofolio">
                                @error('portofolio_url') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div class="grid gap-5 md:grid-cols-2">
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700" for="fieldLinkedin">LinkedIn</label>
                                    <input class="{{ $inputClass }} @error('linkedin_url') border-red-500 @enderror"
                                        id="fieldLinkedin" name="linkedin_url" type="url"
                                        placeholder="https://linkedin.com/in/username"
                                        value="{{ old('linkedin_url', $profile->linkedin_url ?? '') }}"
                                        aria-label="LinkedIn URL">
                                    @error('linkedin_url') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700" for="fieldGithub">GitHub</label>
                                    <input class="{{ $inputClass }} @error('github_url') border-red-500 @enderror"
                                        id="fieldGithub" name="github_url" type="url" placeholder="https://github.com/username"
                                        value="{{ old('github_url', $profile->github_url ?? '') }}"
                                        aria-label="GitHub URL">
                                    @error('github_url') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700" for="fieldDribbble">Dribbble</label>
                                    <input class="{{ $inputClass }} @error('dribbble_url') border-red-500 @enderror"
                                        id="fieldDribbble" name="dribbble_url" type="url"
                                        placeholder="https://dribbble.com/username"
                                        value="{{ old('dribbble_url', $profile->dribbble_url ?? '') }}"
                                        aria-label="Dribbble URL">
                                    @error('dribbble_url') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700" for="fieldKaggle">Kaggle</label>
                                    <input class="{{ $inputClass }} @error('kaggle_url') border-red-500 @enderror"
                                        id="fieldKaggle" name="kaggle_url" type="url" placeholder="https://kaggle.com/username"
                                        value="{{ old('kaggle_url', $profile->kaggle_url ?? '') }}"
                                        aria-label="Kaggle URL">
                                    @error('kaggle_url') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Footer Buttons --}}
                    <div
                        class="sticky bottom-4 z-20 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white/90 p-4 shadow-lg shadow-slate-200/70 backdrop-blur sm:flex-row sm:items-center sm:justify-end">
                        <a href="{{ url()->previous() }}"
                            class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            Batal
                        </a>
                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-100 disabled:cursor-not-allowed disabled:opacity-70"
                            id="submitBtn">
                            Simpan Perubahan
                        </button>
                    </div>
                </main>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@5.1.3/dist/signature_pad.umd.min.js"></script>

    <script>
        (function () {
            'use strict';

            const modal = document.getElementById('signatureModal');
            const openBtn = document.getElementById('openSignatureModal');
            const closeBtn = document.getElementById('closeSignatureModal');
            const cancelBtn = document.getElementById('cancelSignatureModal');
            const clearBtn = document.getElementById('clearCanvasBtn');
            const saveBtn = document.getElementById('saveSignatureBtn');
            const canvas = document.getElementById('signatureCanvas');
            const hiddenInput = document.getElementById('signatureData');
            const previewImg = document.getElementById('signaturePreviewImg');
            const placeholder = document.getElementById('signaturePlaceholder');

            const pad = new SignaturePad(canvas, {
                penColor: '#1e293b',
                minWidth: 1,
                maxWidth: 2.5,
            });

            function resizeCanvas() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                const w = canvas.offsetWidth;
                canvas.width = w * ratio;
                canvas.height = 180 * ratio;
                canvas.getContext('2d').scale(ratio, ratio);
                pad.clear();
            }

            function openModal() {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                setTimeout(resizeCanvas, 50);
            }

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            openBtn.addEventListener('click', openModal);
            closeBtn.addEventListener('click', closeModal);
            cancelBtn.addEventListener('click', closeModal);

            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeModal();
            });

            clearBtn.addEventListener('click', () => pad.clear());

            saveBtn.addEventListener('click', function () {
                if (pad.isEmpty()) {
                    alert('Tanda tangan tidak boleh kosong.');
                    return;
                }
                const dataUrl = pad.toDataURL('image/png');
                hiddenInput.value = dataUrl;

                previewImg.src = dataUrl;
                previewImg.classList.remove('hidden');
                placeholder.classList.add('hidden');

                closeModal();
            });

            const photoInput = document.getElementById('fotoProfilInput');
            const avatarEl = document.getElementById('avatarPreview');
            const topAvatar = document.querySelector('.ep-topbar-avatar');
            const deleteBtn = document.getElementById('deletePhotoBtn');
            const hapusFlag = document.getElementById('hapusFotoFlag');
            const initials = '{{ $initials }}';

            if (photoInput) {
                photoInput.addEventListener('change', function () {
                    const file = this.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        const img = '<img src="' + e.target.result + '" alt="Preview foto profil" class="h-full w-full object-cover">';
                        avatarEl.innerHTML = img;
                        if (topAvatar) topAvatar.innerHTML = img;
                        hapusFlag.value = '0';
                    };
                    reader.readAsDataURL(file);
                });
            }

            if (deleteBtn) {
                deleteBtn.addEventListener('click', function () {
                    avatarEl.innerHTML = initials;
                    if (topAvatar) topAvatar.innerHTML = initials;
                    if (photoInput) photoInput.value = '';
                    hapusFlag.value = '1';
                });
            }

            function setupUpload(inputId, labelId, subId, dropzoneId, existingId) {
                const input = document.getElementById(inputId);
                const labelEl = document.getElementById(labelId);
                const subEl = document.getElementById(subId);
                const dropzone = document.getElementById(dropzoneId);
                const existing = document.getElementById(existingId);
                if (!input) return;

                input.addEventListener('change', function () {
                    const file = this.files[0];
                    if (!file) return;
                    const mb = (file.size / 1024 / 1024).toFixed(2);
                    if (labelEl) labelEl.textContent = file.name;
                    if (subEl) subEl.textContent = mb + ' MB — siap diupload';
                    if (dropzone) {
                        dropzone.classList.remove('hidden');
                        dropzone.classList.add('border-blue-600', 'bg-blue-50');
                    }
                    if (existing) existing.style.display = 'none';
                });
            }

            setupUpload('cvInput', 'cvLabel', 'cvSub', 'cvDropzone', 'cvExisting');
            setupUpload('khsInput', 'khsLabel', 'khsSub', 'khsDropzone', 'khsExisting');

            const form = document.getElementById('editProfileForm');
            const submitBtn = document.getElementById('submitBtn');
            if (form && submitBtn) {
                form.addEventListener('submit', function () {
                    submitBtn.textContent = 'Menyimpan...';
                    submitBtn.disabled = true;
                });
            }

            const skillsContainer = document.getElementById('skillsContainer');
            const hiddenSkillsContainer = document.getElementById('hiddenSkillsContainer');
            const skillInput = document.getElementById('skillInput');
            const addSkillBtn = document.getElementById('addSkillBtn');

            let skillsData = {!! json_encode(old('skills', $profile->skills ?? [])) !!};
            let skills = [];

            if (Array.isArray(skillsData)) {
                skills = skillsData;
            } else if (typeof skillsData === 'string') {
                try {
                    skills = JSON.parse(skillsData);
                    if (!Array.isArray(skills)) skills = [];
                } catch (e) {
                    skills = [];
                }
            }

            function renderSkills() {
                skillsContainer.innerHTML = '';
                hiddenSkillsContainer.innerHTML = '';

                skills.forEach((skill, index) => {
                    const badge = document.createElement('span');
                    badge.className = 'inline-flex items-center gap-2 rounded-lg border border-blue-100 bg-blue-50 px-3 py-1.5 text-sm font-semibold text-blue-700 transition hover:border-red-100 hover:bg-red-50 hover:text-red-600 cursor-pointer';
                    badge.innerHTML = `
                        ${skill}
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    `;
                    badge.title = 'Klik untuk menghapus';
                    badge.onclick = () => { skills.splice(index, 1); renderSkills(); };
                    skillsContainer.appendChild(badge);

                    const hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = 'skills[]';
                    hiddenInput.value = skill;
                    hiddenSkillsContainer.appendChild(hiddenInput);
                });
            }

            function addSkill() {
                const value = skillInput.value.trim();
                if (value && !skills.includes(value)) {
                    skills.push(value);
                    skillInput.value = '';
                    renderSkills();
                }
            }

            addSkillBtn.addEventListener('click', addSkill);
            skillInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') { e.preventDefault(); addSkill(); }
            });

            renderSkills();
        })();
    </script>
@endpush
