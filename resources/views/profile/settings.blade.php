@extends('layouts.main')

@section('title', 'Pengaturan Akun — MAGANGIN')

@section('content')
    @php
        $initial = strtoupper(substr($profile->full_name ?? $user->username ?? 'MG', 0, 1));
        $inputClass = 'w-full px-4 py-3 text-sm border border-gray-200 rounded-lg bg-white text-gray-900 outline-none transition-all hover:border-gray-300 focus:border-blue-700 focus:shadow-[0_0_0_3px_rgba(29,78,216,0.10)]';
    @endphp

    <div class="min-h-screen bg-slate-50 pb-12 pt-6 text-gray-900 font-['Plus_Jakarta_Sans',sans-serif]">
        <div class="mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-8">
            {{-- Page Header --}}
            <section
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
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m15 18-6-6 6-6" />
                                </svg>
                                Profil
                            </a>
                        </nav>
                        <h1 class="text-2xl font-semibold tracking-tight text-slate-950 sm:text-3xl">Pengaturan Akun</h1>
                    </div>
                </div>
            </section>

            @if(session('success'))
                <div class="mt-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium leading-6 text-emerald-800"
                    role="alert">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mt-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm leading-6 text-red-900"
                    role="alert">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75 2.25 20.25h19.5L12 3.75Z" />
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

            <div class="mt-8 grid gap-6 lg:grid-cols-[280px_1fr]">
                {{-- Sidebar --}}
                <aside class="lg:sticky lg:top-24 lg:self-start">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center gap-4 border-b border-slate-100 pb-5">
                            <div
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-blue-700 text-sm font-semibold text-white">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.38a2 2 0 0 0-.73-2.73l-.15-.09a2 2 0 0 1-1-1.74v-.51a2 2 0 0 1 1-1.72l.15-.1a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-950">Pengaturan</p>
                                <p class="mt-1 text-xs text-slate-500">Password akun</p>
                            </div>
                        </div>

                        <a href="{{ route('profile.show') }}"
                            class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                            Kembali ke Profil
                        </a>
                    </div>
                </aside>

                {{-- Password Section --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="mb-6 flex items-center gap-3 border-b border-slate-100 pb-5">
                        <div class="flex h-10 w-10 items-center justify-center rounded-md bg-blue-100 text-blue-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold uppercase text-slate-950">Ubah Password</h2>
                            <p class="mt-1 text-sm text-slate-500">Gunakan minimal 8 karakter.</p>
                        </div>
                    </div>

                    <form action="{{ route('profile.password.update') }}" method="POST" class="grid gap-5">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="current_password" class="mb-2 block text-sm font-medium text-slate-800">Password
                                Saat Ini</label>
                            <input id="current_password" name="current_password" type="password"
                                autocomplete="current-password"
                                class="{{ $inputClass }} @error('current_password') border-red-300 focus:border-red-500 focus:shadow-[0_0_0_3px_rgba(239,68,68,0.10)] @enderror">
                            @error('current_password')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="password" class="mb-2 block text-sm font-medium text-slate-800">Password
                                    Baru</label>
                                <input id="password" name="password" type="password" autocomplete="new-password"
                                    class="{{ $inputClass }} @error('password') border-red-300 focus:border-red-500 focus:shadow-[0_0_0_3px_rgba(239,68,68,0.10)] @enderror">
                                @error('password')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password_confirmation"
                                    class="mb-2 block text-sm font-medium text-slate-800">Konfirmasi Password Baru</label>
                                <input id="password_confirmation" name="password_confirmation" type="password"
                                    autocomplete="new-password" class="{{ $inputClass }}">
                            </div>
                        </div>

                        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                            <a href="{{ route('profile.show') }}"
                                class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 no-underline transition-colors hover:bg-gray-50">
                                Batal
                            </a>
                            <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-100">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z" />
                                    <path d="M17 21v-8H7v8" />
                                    <path d="M7 3v5h8" />
                                </svg>
                                Simpan Password
                            </button>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </div>
@endsection