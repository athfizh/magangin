@extends('layouts.main')

@section('title', 'Edit Profil — MAGANGIN')

@push('styles')
    <!-- Styles handled by Vite Tailwind -->
@endpush

@section('content')

    <div class="min-h-screen text-gray-900 pb-10 pt-8 font-['Plus_Jakarta_Sans',sans-serif]">
        <div class="max-w-[1200px] mx-auto">

            <div class="max-w-3xl mx-auto">

                <!-- Breadcrumb -->
                <p class="text-sm text-slate-500 mb-10"><a href="{{ route('profile.show') }}"
                        class="hover:underline hover:text-slate-900">Profile</a> / <span class="text-slate-900">Edit
                        Profile</span></p>

                @if(session('success'))
                    <div class="flex items-start gap-2.5 px-4 py-3.5 rounded-[10px] text-[13.5px] font-medium leading-[1.55] bg-green-50 text-green-800 border border-green-300 mb-7"
                        role="alert">
                        <svg width="16" height="16" fill="none" viewBox="0 0 16 16" aria-hidden="true" class="mt-0.5 shrink-0">
                            <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.4" />
                            <path d="M5 8l2 2 4-4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="flex items-start gap-2.5 px-4 py-3.5 rounded-[10px] text-[13.5px] font-medium leading-[1.55] bg-red-50 text-red-900 border border-red-300 mb-7"
                        role="alert">
                        <svg width="16" height="16" fill="none" viewBox="0 0 16 16" aria-hidden="true" class="mt-0.5 shrink-0">
                            <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.4" />
                            <path d="M8 5v3M8 11v.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" />
                        </svg>
                        <div>
                            <strong>Terdapat kesalahan:</strong>
                            <ul class="list-disc pl-4 mt-1">
                                @foreach($errors->all() as $error)
                                    <li class="text-[13px] mt-0.5">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data"
                    id="editProfileForm" novalidate>
                    @csrf
                    @method('PUT')

                    {{-- ══════════════════════
                    FOTO PROFIL
                    ══════════════════════ --}}
                    <div class="mb-8 pb-5 border-b border-gray-200">
                        <h2 class="text-lg font-medium uppercase text-slate-900 mb-[18px]">Foto Profil</h2>

                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5 mb-5">
                            <div class="w-20 h-20 rounded-full bg-blue-50 border border-gray-100 flex items-center justify-center font-semibold text-2xl text-blue-600 shrink-0 overflow-hidden"
                                id="avatarPreview" aria-label="Preview foto profil">
                                @if($profile && $profile->photo_path)
                                    <img src="{{ Storage::url($profile->photo_path) }}" alt="Foto profil saat ini"
                                        class="w-full h-full object-cover">
                                @else
                                    {{ strtoupper(substr(auth()->user()->username ?? '', 0, 2)) }}
                                @endif
                            </div>
                            <div>
                                <div class="flex flex-wrap gap-2.5 mt-7 sm:mt-0">
                                    <button type="button"
                                        class="px-3 py-1.5 border-[1.5px] border-gray-200 rounded-md bg-white text-gray-900 text-sm font-medium flex items-center justify-center transition-colors hover:bg-gray-50 hover:border-gray-300 w-full sm:w-auto"
                                        onclick="document.getElementById('fotoProfilInput').click()"
                                        aria-label="Upload foto profil baru">
                                        Upload foto baru
                                    </button>
                                    <button type="button"
                                        class="px-3 py-1.5 border-[1.5px] border-red-200 rounded-md bg-white text-red-500 text-sm font-medium transition-colors hover:bg-red-50 w-full sm:w-auto"
                                        id="deletePhotoBtn" aria-label="Hapus foto profil">
                                        Hapus
                                    </button>
                                </div>
                                <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                                    JPG atau PNG, maks. 2 MB. Disarankan 400×400 px.
                                </p>
                            </div>
                        </div>

                        <input type="file" id="fotoProfilInput" name="photo_path" accept="image/jpeg,image/png,image/webp"
                            style="display:none" aria-label="Pilih foto profil">
                        <input type="hidden" name="hapus_foto" id="hapusFotoFlag" value="0">
                    </div>

                    {{-- ══════════════════════
                    INFORMASI AKADEMIK & PRIBADI
                    ══════════════════════ --}}
                    <div class="mb-8 pb-15 border-b border-gray-200">
                        <h2 class="text-lg font-medium uppercase text-slate-900 mb-[18px]">Informasi Pribadi & Akademik</h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">

                            {{-- Nama Lengkap --}}
                            <div>
                                <label class="flex items-center gap-1.5 text-base font-normal text-slate-900 mb-2.5">Nama
                                    Lengkap</label>
                                <div
                                    class="px-4 py-2.5 border border-gray-200 rounded-lg bg-gray-100 text-sm text-slate-800 font-medium cursor-not-allowed">
                                    {{ $profile->full_name ?? '-' }}
                                </div>
                                @error('full_name') <p class="text-red-500 text-[0.8rem] mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- NIM --}}
                            <div>
                                <label
                                    class="flex items-center gap-1.5 text-base font-normal text-slate-900 mb-2.5">NIM</label>
                                <div
                                    class="px-4 py-2.5 border border-gray-200 rounded-lg bg-gray-100 text-sm text-slate-800 font-medium cursor-not-allowed">
                                    {{ $profile->nim ?? '-' }}
                                </div>
                                @error('nim') <p class="text-red-500 text-[0.8rem] mt-1.5">{{ $message }}</p> @enderror
                            </div>

                            {{-- Program Studi --}}
                            <div>
                                <label class="flex items-center gap-1.5 text-base font-normal text-slate-900 mb-2.5">Program
                                    Studi</label>
                                @if($isStudent)
                                    <div
                                        class="px-4 py-2.5 border border-gray-200 rounded-lg bg-gray-100 text-sm text-slate-800 font-medium cursor-not-allowed">
                                        {{ $profile->program_studi ?? '-' }}
                                    </div>
                                @else
                                    <input
                                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm text-gray-900 bg-white outline-none transition-all hover:border-gray-300 focus:border-blue-600 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.08)] @error('program_studi') border-red-500 @enderror"
                                        name="program_studi" type="text"
                                        value="{{ old('program_studi', $profile->program_studi ?? '') }}">
                                @endif
                                @error('program_studi') <p class="text-red-500 text-[0.8rem] mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Kelas --}}
                            <div>
                                <label
                                    class="flex items-center gap-1.5 text-base font-normal text-slate-900 mb-2.5">Kelas</label>
                                @if($isStudent)
                                    <div
                                        class="px-4 py-2.5 border border-gray-200 rounded-lg bg-gray-100 text-sm text-slate-800 font-medium cursor-not-allowed">
                                        {{ $profile->kelas ?? '-' }}
                                    </div>
                                @else
                                    <input
                                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm text-gray-900 bg-white outline-none transition-all hover:border-gray-300 focus:border-blue-600 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.08)] @error('kelas') border-red-500 @enderror"
                                        name="kelas" type="text" value="{{ old('kelas', $profile->kelas ?? '') }}">
                                @endif
                                @error('kelas') <p class="text-red-500 text-[0.8rem] mt-1.5">{{ $message }}</p> @enderror
                            </div>

                            {{-- Angkatan --}}
                            <div>
                                <label
                                    class="flex items-center gap-1.5 text-base font-normal text-slate-900 mb-2.5">Angkatan
                                    (Tahun Masuk)</label>
                                @if($isStudent)
                                    <div
                                        class="px-4 py-2.5 border border-gray-200 rounded-lg bg-gray-100 text-sm text-slate-800 font-medium cursor-not-allowed">
                                        {{ $profile->angkatan ?? '-' }}
                                    </div>
                                @else
                                    <input
                                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm text-gray-900 bg-white outline-none transition-all hover:border-gray-300 focus:border-blue-600 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.08)] @error('angkatan') border-red-500 @enderror"
                                        name="angkatan" type="number" placeholder="Contoh: 2022"
                                        value="{{ old('angkatan', $profile->angkatan ?? '') }}">
                                @endif
                                @error('angkatan') <p class="text-red-500 text-[0.8rem] mt-1.5">{{ $message }}</p> @enderror
                            </div>

                            {{-- Semester Saat Ini (Otomatis) --}}
                            <div>
                                <label
                                    class="flex items-center gap-1.5 text-base font-normal text-slate-900 mb-2.5">Semester
                                    Saat Ini</label>
                                <div
                                    class="px-4 py-2.5 border border-gray-200 rounded-lg bg-gray-100 text-sm text-slate-800 font-medium cursor-not-allowed">
                                    {{ $profile->semester ?? '-' }} (Dihitung Otomatis)
                                </div>
                            </div>
                        </div>

                        {{-- Kontak --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-4 border-t border-gray-100">
                            <div>
                                <label class="flex items-center gap-1.5 text-base font-normal text-slate-900 mb-2.5"
                                    for="fieldEmail">
                                    Email
                                </label>
                                <input
                                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-white text-gray-900 outline-none transition-all hover:border-gray-300 focus:border-blue-600 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.08)] @error('email') border-red-500 @enderror"
                                    id="fieldEmail" name="email" type="email"
                                    value="{{ old('email', $profile->email ?? '') }}" required>
                                @error('email') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="flex items-center gap-1.5 text-base font-normal text-slate-900 mb-2.5"
                                    for="fieldWa">
                                    Nomor WhatsApp / HP
                                </label>
                                <input
                                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-white text-gray-900 outline-none transition-all hover:border-gray-300 focus:border-blue-600 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.08)] @error('no_hp') border-red-500 @enderror"
                                    id="fieldWa" name="no_hp" type="tel" value="{{ old('no_hp', $profile->no_hp ?? '') }}"
                                    placeholder="08xxxxxxxxxxx">
                                @error('no_hp') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SIGNATURE -->
                    <div class="mb-10 pb-15 border-b border-gray-200">
                        <h2 class="text-lg font-medium uppercase text-slate-900 mb-[18px]">TANDA TANGAN</h2>

                        {{-- Preview & trigger --}}
                        <div class="flex items-center gap-4 mb-3">
                            <div class="w-64 h-28 border border-gray-300 rounded-md bg-background flex items-center justify-center "
                                id="signaturePreview">
                                <span class="text-xs text-gray-500 {{ $profile->signature_path ? 'hidden' : '' }}"
                                    id="signaturePlaceholder">Belum ada tanda tangan</span>
                                <img id="signaturePreviewImg"
                                    src="{{ $profile->signature_path ? Storage::url($profile->signature_path) : '' }}"
                                    alt="Tanda tangan"
                                    class="{{ $profile->signature_path ? '' : 'hidden' }} w-full h-full object-contain p-1">
                            </div>
                            <div class="flex flex-col gap-2">
                                <button type="button" id="openSignatureModal"
                                    class="hover:underline cursor-pointer text-sm font-medium text-slate-900 flex items-center gap-2">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 20h9" />
                                        <path d="M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z" />
                                    </svg>
                                    Buat Tanda Tangan Di sini
                                </button>
                            </div>
                        </div>
                        <input type="hidden" name="signature_data" id="signatureData">
                        <small class="text-gray-400">Klik tombol "Buat Tanda Tangan"
                            untuk membuat tanda tangan digital</small>

                    </div>

                    {{-- ── SIGNATURE MODAL ── --}}
                    <div id="signatureModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4">
                        <div class="bg-white rounded-xl shadow-xl w-full max-w-xl">

                            {{-- Modal Header --}}
                            <div class="flex items-center justify-between px-6 py-4">
                                <h3 class="text-base font-medium text-gray-700">Tanda Tangan Digital</h3>
                                <button type="button" id="closeSignatureModal"
                                    class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-gray-100 hover:text-slate-700 transition">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="18" y1="6" x2="6" y2="18" />
                                        <line x1="6" y1="6" x2="18" y2="18" />
                                    </svg>
                                </button>
                            </div>

                            {{-- Modal Body --}}
                            <div class="px-6 py-5">
                                <p class="text-xs text-gray-500 mb-3">Tanda tangani di area bawah ini menggunakan mouse
                                    atau jari.</p>
                                <div class="border border-gray-200 rounded-xl overflow-hidden bg-gray-50 relative">
                                    <canvas id="signatureCanvas" class="w-full touch-none cursor-crosshair"
                                        height="180"></canvas>
                                </div>
                            </div>

                            {{-- Modal Footer --}}
                            <div class="flex items-center justify-between px-6 pb-5">
                                <button type="button" id="clearCanvasBtn"
                                    class="px-4 py-2 text-sm font-medium text-slate-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                                    Ulangi
                                </button>
                                <div class="flex gap-2.5">
                                    <button type="button" id="cancelSignatureModal"
                                        class="px-4 py-2 text-sm font-medium text-slate-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                                        Batal
                                    </button>
                                    <button type="button" id="saveSignatureBtn"
                                        class="px-5 py-2 text-sm font-semibold text-white bg-blue-700 rounded-lg hover:bg-blue-800 transition">
                                        Simpan Tanda Tangan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- KEAHLIAN (SKILLS) -->
                    <div class="mb-10 pb-5 border-b border-gray-200">
                        <h2 class="text-lg font-medium uppercase text-slate-900 mb-[18px]">KEAHLIAN</h2>

                        <div class="mb-5">

                            <div class="flex flex-wrap gap-2 mb-3" id="skillsContainer">
                                {{-- Badges will be rendered here by JS --}}
                            </div>

                            <div class="flex items-center gap-2">
                                <input type="text" id="skillInput"
                                    class="flex-1 px-3 py-2.5 border border-gray-200 rounded-lg text-sm text-slate-800 bg-white transition-all outline-none focus:border-blue-700 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.1)]"
                                    placeholder="Ketik keahlian (contoh: Laravel) lalu tekan Enter">
                                <button type="button" id="addSkillBtn"
                                    class="px-4 py-2.5 bg-gray-100 text-slate-800 text-sm font-medium rounded-lg hover:bg-gray-200 transition border border-gray-200">Tambah</button>
                            </div>
                            <p class="text-xs text-slate-00 mt-2">Tekan ENTER pada keyboard atau tombol Tambah untuk
                                memasukkan skill.</p>

                            {{-- Hidden inputs to store the array for Laravel --}}
                            <div id="hiddenSkillsContainer"></div>

                            @error('skills')
                                <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- DOKUMEN MAGANG -->
                    <div class="mb-10 pb-5 border-b border-gray-200">
                        <h2 class="text-lg font-medium uppercase text-slate-900 mb-[18px]">DOKUMEN MAGANG</h2>

                        {{-- CV ATS --}}
                        <div class="mb-5">
                            <div class="flex items-center gap-1.5 text-base font-normal text-slate-900 mb-2.5">
                                CV ATS
                            </div>

                            @if($profile && $profile->cv_path)
                                <div class="flex items-center gap-2.5 px-4 py-2.5 bg-gray-100 border border-gray-200 rounded-lg mb-2.5 text-sm text-slate-800 flex-wrap"
                                    id="cvExisting">
                                    <svg width="16" height="16" fill="none" viewBox="0 0 16 16" aria-hidden="true"
                                        class="text-slate-500 shrink-0">
                                        <rect x="2" y="1" width="12" height="14" rx="2" stroke="currentColor"
                                            stroke-width="1.3" />
                                        <path d="M5 5h6M5 8h6M5 11h3" stroke="currentColor" stroke-width="1.3"
                                            stroke-linecap="round" />
                                    </svg>
                                    <span
                                        class="flex-1 overflow-hidden overflow-ellipsis whitespace-nowrap font-medium">{{ basename($profile->cv_path) }}</span>
                                    <a href="{{ Storage::url($profile->cv_path) }}" target="_blank" rel="noopener noreferrer"
                                        class="text-sm font-medium text-blue-700 no-underline px-2.5 py-1 rounded-md transition-colors hover:bg-blue-50 shrink-0">Lihat</a>
                                    <button type="button"
                                        class="text-sm font-medium text-slate-900 bg-white border border-gray-300 rounded-md px-2.5 py-1 cursor-pointer transition-colors hover:bg-gray-200 shrink-0"
                                        onclick="document.getElementById('cvInput').click()">Ganti</button>
                                </div>
                            @endif

                            <div class="border-2 border-dashed border-gray-200 rounded-lg p-6 text-center cursor-pointer transition-all hover:border-blue-600 hover:bg-blue-50 outline-none @if($profile && $profile->cv_path) hidden @endif"
                                id="cvDropzone" onclick="document.getElementById('cvInput').click()" role="button"
                                tabindex="0" aria-label="Upload CV ATS" onkeydown="if(event.key==='Enter')this.click()">
                                <div class="w-10 h-10 mx-auto mb-2.5 text-slate-400 flex items-center justify-center">
                                    <svg width="32" height="32" fill="none" viewBox="0 0 32 32" aria-hidden="true">
                                        <rect x="6" y="3" width="20" height="26" rx="3" stroke="currentColor"
                                            stroke-width="1.5" />
                                        <path d="M11 10h10M11 15h10M11 20h6" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" />
                                    </svg>
                                </div>
                                <div class="text-sm font-medium text-slate-900" id="cvLabel">Klik untuk upload CV ATS</div>
                                <div class="text-xs text-slate-400 mt-1" id="cvSub">PDF, maks. 5 MB — format ATS-friendly
                                    disarankan</div>
                            </div>
                            <input type="file" id="cvInput" name="cv_path" accept=".pdf" style="display:none"
                                aria-label="Pilih file CV ATS">
                            @error('cv_path') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        {{-- KHS --}}
                        <div class="mb-5">
                            <div class="flex items-center gap-1.5 text-base font-normal text-slate-900 mb-2.5">
                                KHS (Kartu Hasil Studi)
                            </div>

                            @if($profile && $profile->khs_path)
                                <div class="flex items-center gap-2.5 px-4 py-2.5 bg-gray-100 border border-gray-200 rounded-lg mb-2.5 text-sm text-slate-800 flex-wrap"
                                    id="khsExisting">
                                    <svg width="16" height="16" fill="none" viewBox="0 0 16 16" aria-hidden="true"
                                        class="text-slate-500 shrink-0">
                                        <rect x="2" y="1" width="12" height="14" rx="2" stroke="currentColor"
                                            stroke-width="1.3" />
                                        <path d="M5 5h6M5 8h4" stroke="currentColor" stroke-width="1.3"
                                            stroke-linecap="round" />
                                        <path d="M5 11l1.5 1.5 3-3" stroke="currentColor" stroke-width="1.3"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <span
                                        class="flex-1 overflow-hidden overflow-ellipsis whitespace-nowrap font-medium">{{ basename($profile->khs_path) }}</span>
                                    <a href="{{ Storage::url($profile->khs_path) }}" target="_blank" rel="noopener noreferrer"
                                        class="text-sm font-medium text-blue-600 no-underline px-2.5 py-1 rounded-md transition-colors hover:bg-blue-50 shrink-0">Lihat</a>
                                    <button type="button"
                                        class="text-sm font-medium text-slate-900 bg-white border border-gray-300 rounded-md px-2.5 py-1 cursor-pointer transition-colors hover:bg-gray-200 shrink-0"
                                        onclick="document.getElementById('khsInput').click()">Ganti</button>
                                </div>
                            @endif

                            <div class="border-2 border-dashed border-gray-200 rounded-lg p-6 text-center cursor-pointer transition-all hover:border-blue-600 hover:bg-blue-50 outline-none @if($profile && $profile->khs_path) hidden @endif"
                                id="khsDropzone" onclick="document.getElementById('khsInput').click()" role="button"
                                tabindex="0" aria-label="Upload KHS" onkeydown="if(event.key==='Enter')this.click()">
                                <div class="w-10 h-10 mx-auto mb-2.5 text-slate-400 flex items-center justify-center">
                                    <svg width="32" height="32" fill="none" viewBox="0 0 32 32" aria-hidden="true">
                                        <rect x="6" y="3" width="20" height="26" rx="3" stroke="currentColor"
                                            stroke-width="1.5" />
                                        <path d="M11 10h10M11 15h7" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" />
                                        <path d="M11 22l2 2 4-4" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div class="text-sm font-medium text-slate-900" id="khsLabel">Klik untuk upload KHS terbaru
                                </div>
                                <div class="text-xs text-slate-400 mt-1" id="khsSub">PDF atau JPG, maks. 5 MB — semester
                                    terakhir</div>
                            </div>
                            <input type="file" id="khsInput" name="khs_path" accept=".pdf,image/jpeg,image/png"
                                style="display:none" aria-label="Pilih file KHS">
                            @error('khs_path') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- ══════════════════════
                    PORTOFOLIO & TAUTAN
                    ══════════════════════ --}}
                    <div class="mb-10 pb-5 border-b border-gray-200">
                        <h2 class="text-lg font-medium uppercase text-slate-900 mb-[18px]">Portofolio & Tautan</h2>

                        <div class="mb-5">
                            <label class="flex items-center gap-1.5 text-base font-normal text-slate-900 mb-2.5"
                                for="fieldPorto">Link
                                Portofolio</label>
                            <div
                                class="flex items-stretch border border-gray-200 rounded-lg overflow-hidden bg-white transition-all hover:border-gray-300 focus-within:border-blue-600 focus-within:shadow-[0_0_0_3px_rgba(37,99,235,0.08)] @error('portofolio_url') border-red-500 @enderror">
                                <span
                                    class="flex items-center px-3 py-2.5 text-sm font-medium text-slate-500 bg-gray-100 border-r border-gray-200 whitespace-nowrap shrink-0 select-none">https://</span>
                                <input class="flex-1 px-3 py-2.5 text-sm bg-transparent text-gray-900 outline-none w-full"
                                    id="fieldPorto" name="portofolio_url" type="url"
                                    placeholder="portofolio.com atau notion.so/username"
                                    value="{{ old('portofolio_url', $profile->portofolio_url ?? '') }}"
                                    aria-label="Link portofolio">
                            </div>
                            @error('portofolio_url') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- ══════════════════════
                    PROFIL SOSIAL
                    ══════════════════════ --}}
                    <div class="mb-10 ">
                        <h2 class="text-lg font-medium uppercase text-slate-900 mb-[18px]">Portofolio & Tautan</h2>

                        {{-- LinkedIn --}}
                        <div class="flex items-start gap-4 mb-5">
                            <div class="w-10 h-10 bg-blue-600 border border-gray-200 rounded-lg flex items-center justify-center shrink-0 text-white mt-7"
                                aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <rect x="1" y="1" width="14" height="14" rx="3" stroke="currentColor"
                                        stroke-width="1.2" />
                                    <path d="M5 11V7M5 5v.5" stroke="currentColor" stroke-width="1.3"
                                        stroke-linecap="round" />
                                    <path d="M8 11V8.5c0-1 .6-1.5 1.5-1.5S11 8 11 8.5V11" stroke="currentColor"
                                        stroke-width="1.2" stroke-linecap="round" />
                                </svg>
                            </div>
                            <div class="flex-1">
                                <label class="flex items-center gap-1.5 text-base font-normal text-slate-900 mb-2.5"
                                    for="fieldLinkedin">LinkedIn</label>
                                <div
                                    class="flex items-stretch border border-gray-200 rounded-lg overflow-hidden bg-white transition-all hover:border-gray-300 focus-within:border-blue-600 focus-within:shadow-[0_0_0_3px_rgba(37,99,235,0.08)] @error('linkedin_url') border-red-500 @enderror">
                                    <span
                                        class="flex items-center px-3 py-2.5 text-sm font-medium text-slate-500 bg-gray-100 border-r border-gray-200 whitespace-nowrap shrink-0 select-none">linkedin.com/in/</span>
                                    <input
                                        class="flex-1 px-3 py-2.5 text-sm bg-transparent text-gray-900 outline-none w-full"
                                        id="fieldLinkedin" name="linkedin_url" type="text" placeholder="username-linkedin"
                                        value="{{ old('linkedin_url', $profile->linkedin_url ?? '') }}"
                                        aria-label="LinkedIn username">
                                </div>
                                @error('linkedin_url') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- GitHub --}}
                        <div class="flex items-start gap-4 mb-5">
                            <div class="w-10 h-10 bg-gray-400 border border-gray-200 rounded-lg flex items-center justify-center shrink-0 text-white mt-7"
                                aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path
                                        d="M8 1C4.13 1 1 4.13 1 8c0 3.09 2.01 5.71 4.79 6.63.35.06.48-.15.48-.34v-1.2c-1.95.42-2.36-.94-2.36-.94-.32-.81-.78-1.03-.78-1.03-.64-.43.05-.42.05-.42.7.05 1.07.72 1.07.72.62 1.06 1.63.75 2.03.57.06-.45.24-.75.44-.92-1.55-.18-3.19-.78-3.19-3.45 0-.76.27-1.39.72-1.87-.07-.18-.31-.89.07-1.85 0 0 .59-.19 1.92.72A6.7 6.7 0 018 4.82c.59 0 1.19.08 1.75.23 1.33-.9 1.91-.72 1.91-.72.38.96.14 1.67.07 1.85.45.49.72 1.11.72 1.87 0 2.68-1.64 3.27-3.2 3.44.25.22.47.64.47 1.29v1.92c0 .19.13.4.48.34A7.002 7.002 0 0015 8c0-3.87-3.13-7-7-7z"
                                        fill="currentColor" />
                                </svg>
                            </div>
                            <div class="flex-1">
                                <label class="flex items-center gap-1.5 text-base font-normal text-slate-900 mb-2.5"
                                    for="fieldGithub">GitHub</label>
                                <div
                                    class="flex items-stretch border border-gray-200 rounded-lg overflow-hidden bg-white transition-all hover:border-gray-300 focus-within:border-blue-600 focus-within:shadow-[0_0_0_3px_rgba(37,99,235,0.08)] @error('github_url') border-red-500 @enderror">
                                    <span
                                        class="flex items-center px-3 py-2.5 text-sm font-medium text-slate-500 bg-gray-100 border-r border-gray-200 whitespace-nowrap shrink-0 select-none">github.com/</span>
                                    <input
                                        class="flex-1 px-3 py-2.5 text-sm bg-transparent text-gray-900 outline-none w-full"
                                        id="fieldGithub" name="github_url" type="text" placeholder="username-github"
                                        value="{{ old('github_url', $profile->github_url ?? '') }}"
                                        aria-label="GitHub username">
                                </div>
                                @error('github_url') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Dribbble --}}
                        <div class="flex items-start gap-4 mb-5">
                            <div class="w-10 h-10 bg-pink-400 border border-gray-200 rounded-lg flex items-center justify-center shrink-0 text-white mt-7"
                                aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <circle cx="8" cy="8" r="6.5" stroke="currentColor" stroke-width="1.2" />
                                    <path d="M1.5 8c1.5-1 3.5-1.5 6.5-1.5s5 .5 6.5 1.5" stroke="currentColor"
                                        stroke-width="1.1" />
                                    <path d="M5 2.5C6.5 4.5 7 7 7 10.5" stroke="currentColor" stroke-width="1.1" />
                                    <path d="M11 2.5C10 4.5 9.5 7 9.5 10.5" stroke="currentColor" stroke-width="1.1" />
                                </svg>
                            </div>
                            <div class="flex-1">
                                <label class="flex items-center gap-1.5 text-base font-normal text-slate-900 mb-2.5"
                                    for="fieldDribbble">Dribbble</label>
                                <div
                                    class="flex items-stretch border border-gray-200 rounded-lg overflow-hidden bg-white transition-all hover:border-gray-300 focus-within:border-blue-600 focus-within:shadow-[0_0_0_3px_rgba(37,99,235,0.08)] @error('dribbble_url') border-red-500 @enderror">
                                    <span
                                        class="flex items-center px-3 py-2.5 text-sm font-medium text-slate-500 bg-gray-100 border-r border-gray-200 whitespace-nowrap shrink-0 select-none">dribbble.com/</span>
                                    <input
                                        class="flex-1 px-3 py-2.5 text-sm bg-transparent text-gray-900 outline-none w-full"
                                        id="fieldDribbble" name="dribbble_url" type="text" placeholder="username-dribbble"
                                        value="{{ old('dribbble_url', $profile->dribbble_url ?? '') }}"
                                        aria-label="Dribbble username">
                                </div>
                                @error('dribbble_url') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Kaggle --}}
                        <div class="flex items-start gap-4 mb-5">
                            <div class="w-10 h-10 bg-sky-700 border border-gray-200 rounded-lg flex items-center justify-center shrink-0 text-white mt-7"
                                aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <rect x="1" y="1" width="14" height="14" rx="2" stroke="currentColor"
                                        stroke-width="1.2" />
                                    <path d="M4 12l3-8 2 5 1.5-3 1.5 3" stroke="currentColor" stroke-width="1.2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="flex-1">
                                <label class="flex items-center gap-1.5 text-base font-normal text-slate-900 mb-2.5"
                                    for="fieldKaggle">Kaggle</label>
                                <div
                                    class="flex items-stretch border border-gray-200 rounded-lg overflow-hidden bg-white transition-all hover:border-gray-300 focus-within:border-blue-600 focus-within:shadow-[0_0_0_3px_rgba(37,99,235,0.08)] @error('kaggle_url') border-red-500 @enderror">
                                    <span
                                        class="flex items-center px-3 py-2.5 text-sm font-medium text-slate-500 bg-gray-100 border-r border-gray-200 whitespace-nowrap shrink-0 select-none">kaggle.com/</span>
                                    <input
                                        class="flex-1 px-3 py-2.5 text-sm bg-transparent text-gray-900 outline-none w-full"
                                        id="fieldKaggle" name="kaggle_url" type="text" placeholder="username-kaggle"
                                        value="{{ old('kaggle_url', $profile->kaggle_url ?? '') }}"
                                        aria-label="Kaggle username">
                                </div>
                                @error('kaggle_url') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- ── Footer Buttons ── --}}
                    <div class="mt-12 mb-7 flex flex-wrap gap-3 items-center justify-end border-t border-gray-100 pt-6">
                        <a href="{{ url()->previous() }}"
                            class="px-5 py-2.5 rounded-lg text-sm font-medium no-underline text-gray-700 bg-white border border-gray-200 transition-colors hover:bg-gray-50 hover:border-gray-300 flex items-center justify-center min-w-[100px] w-full sm:w-auto">
                            Batal
                        </a>
                        <button type="submit"
                            class="px-5 py-2.5 rounded-lg text-sm font-medium text-white bg-blue-700 border-none cursor-pointer transition-all hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-100 disabled:opacity-70 disabled:cursor-not-allowed flex items-center justify-center min-w-[160px] w-full sm:w-auto"
                            id="submitBtn">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>

@endsection

@push('scripts')
    <script src="
                                                                            https://cdn.jsdelivr.net/npm/signature_pad@5.1.3/dist/signature_pad.umd.min.js
                                                                            "></script>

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
                setTimeout(resizeCanvas, 50); // wait for modal to be visible
            }

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            openBtn.addEventListener('click', openModal);
            closeBtn.addEventListener('click', closeModal);
            cancelBtn.addEventListener('click', closeModal);

            // Close on backdrop click
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });

            // Close on Escape key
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

                // Update preview
                previewImg.src = dataUrl;
                previewImg.classList.remove('hidden');
                placeholder.classList.add('hidden');

                closeModal();
            });

            /* ── Avatar preview ── */
            const photoInput = document.getElementById('fotoProfilInput');
            const avatarEl = document.getElementById('avatarPreview');
            const topAvatar = document.querySelector('.ep-topbar-avatar');
            const deleteBtn = document.getElementById('deletePhotoBtn');
            const hapusFlag = document.getElementById('hapusFotoFlag');
            const initials = '{{ strtoupper(substr(auth()->user()->username ?? '', 0, 2)) }}';

            if (photoInput) {
                photoInput.addEventListener('change', function () {
                    const file = this.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        avatarEl.innerHTML = '<img src="' + e.target.result + '" alt="Preview foto profil">';
                        if (topAvatar) topAvatar.innerHTML = '<img src="' + e.target.result + '" alt="Avatar">';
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

            /* ── File upload feedback ── */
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

            /* ── Submit loading state ── */
            const form = document.getElementById('editProfileForm');
            const submitBtn = document.getElementById('submitBtn');
            if (form && submitBtn) {
                form.addEventListener('submit', function () {
                    submitBtn.textContent = 'Menyimpan…';
                    submitBtn.disabled = true;
                });
            }

            /* ── Skills Logic ── */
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
                    badge.className = 'inline-flex items-center gap-2 px-3 py-1.5 bg-blue-50 text-blue-700 text-sm font-semibold rounded-lg border border-blue-200 transition-all hover:bg-red-50 hover:text-red-600 hover:border-red-100 cursor-pointer';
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