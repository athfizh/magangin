@extends('layouts.main')
@section('title', 'Buat Logbook Magang')

@php

    function getJurusanName($name): string
    {
        switch ($name) {
            case "TI":
                return "Teknik Informatika";
            case "SIB":
                return "Sistem Informasi Bisnis";
            case "PPLS":
                return "Pengembangan Piranti Lunak Situs";
            default:
                return "-";
        }
    }

@endphp

@section('content')
    <div class="bg-background py-8">
        <div class="max-w-[1200px] mx-auto px-6">

            {{-- Breadcrumb & Header --}}
            <div class="mb-8">
                <a href="{{ route('profile.show', ['tab' => 'logbooks']) }}"
                    class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-blue-600 transition-colors mb-4">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Profil
                </a>
                <h1 class="text-3xl font-bold text-slate-900">Buat Logbook Baru</h1>
                <p class="text-gray-500 mt-2">Catat progres dan aktivitas magang Anda pada periode tertentu.</p>
            </div>


            @if(session('error'))
                <div class="mb-6 flex items-start gap-3 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            <form action="{{ route('profile.logbooks.store') }}" method="POST" id="logbookForm">
                @csrf

                {{-- SECTION 1: Informasi Dasar --}}
                <div class="flex items-center gap-3  bg-gray-50 py-6 border border-gray-200 px-6 rounded-t-lg">
                    <div class="flex items-center justify-center w-8 h-8 rounded-md bg-blue-100 text-blue-600 font-bold">
                        1</div>
                    <h2 class="text-base font-semibold text-slate-900">Informasi Dasar</h2>
                </div>

                <div class="p-6 border-l border-gray-200 border-r border-b rounded-b-lg">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2 flex gap-x-5">
                            <div class="w-full">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama <span></label>
                                <input type="text" name="name" value="{{ $profile->full_name }}" disabled
                                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg cursor-not-allowed bg-gray-50 text-gray-900 outline-none transition-all hover:border-gray-300 focus:border-blue-600 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.08)]">
                            </div>
                            <div class="w-full">
                                <label class="block text-sm font-medium text-gray-700 mb-2">NIM <span></label>
                                <input type="text" name="name" value="{{ $profile->nim }}" disabled
                                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg cursor-not-allowed bg-gray-50 text-gray-900 outline-none transition-all hover:border-gray-300 focus:border-blue-600 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.08)]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Program Studi <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ getJurusanName($profile->program_studi) }}" disabled
                                class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg cursor-not-allowed bg-gray-50 text-gray-900 outline-none transition-all hover:border-gray-300 focus:border-blue-600 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.08)]">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Mitra <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ $vacancy->mitra->name }}" disabled
                                class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg cursor-not-allowed bg-gray-50 text-gray-900 outline-none transition-all hover:border-gray-300 focus:border-blue-600 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.08)]">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                            <input type="date" name="start_date" id="startDate" readonly
                                class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-gray-50 text-gray-900 outline-none cursor-not-allowed">
                            <p class="mt-1.5 text-xs text-gray-500">Otomatis dari tanggal aktivitas paling awal.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
                            <input type="date" name="end_date" id="endDate" readonly
                                class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-gray-50 text-gray-900 outline-none cursor-not-allowed">
                            <p class="mt-1.5 text-xs text-gray-500">Otomatis dari tanggal aktivitas paling akhir.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <div
                                class="px-4 py-2.5 border border-gray-200 rounded-lg bg-gray-50 text-sm text-gray-500 font-medium cursor-not-allowed inline-flex items-center gap-2 w-full">
                                <span class="w-2 h-2 rounded-full bg-gray-400"></span> Draft
                            </div>
                            <input type="hidden" name="status" value="draft">
                        </div>
                    </div>
                </div>

                {{-- SECTION 2: Daftar Aktivitas --}}
                <div
                    class="mt-10 flex items-center justify-between gap-4 bg-gray-50 p-6 border rounded-t-lg border-gray-200">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex items-center justify-center w-8 h-8 rounded-md bg-blue-100 text-blue-600 font-bold">
                            2</div>
                        <h2 class="text-base font-semibold text-slate-900">Detail Aktivitas</h2>
                    </div>
                    <button type="button" id="addRowBtn"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-blue-700 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Baris
                    </button>
                </div>

                <div class="p-6 bg-white border-r border-b border-l border-gray-200 rounded-b-lg">
                    <div class="mb-5 flex items-start gap-3 rounded-xl border border-blue-100 bg-blue-50 px-4 py-3 text-sm text-blue-800">
                        <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 20h9" />
                            <path d="M12 4h9" />
                            <path d="M4 9h16" />
                            <path d="M4 15h16" />
                            <path d="M4 4v16" />
                        </svg>
                        <div>
                            <p class="font-semibold">Logbook sebaiknya berisi minimal 7 hari kegiatan atau 1 minggu.</p>
                            <p class="mt-1 text-blue-700">Tanggal mulai dan tanggal akhir akan dihitung otomatis dari baris aktivitas pertama dan terakhir berdasarkan tanggal yang diisi.</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto border border-gray-200 rounded-xl bg-white">
                        <table class="w-full text-left border-collapse" id="activitiesTable">
                            <thead>
                                <tr class="bg-gray-50 text-sm text-gray-500 border-b border-gray-200">
                                    <th class="px-4 py-3 font-medium w-52">Hari, Tanggal</th>
                                    <th class="px-4 py-3 font-medium w-32">Jam Masuk</th>
                                    <th class="px-4 py-3 font-medium w-32">Jam Pulang</th>
                                    <th class="px-4 py-3 font-medium w-64">Deskripsi Aktivitas</th>
                                    <th class="px-4 py-3 font-medium w-16 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                {{-- Baris Pertama Default --}}
                                <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50/50 transition-colors">
                                    <td class="px-4 py-3 align-top">
                                        <input type="date" name="activities[0][date]" required
                                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <input type="time" name="activities[0][start_time]" required
                                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <input type="time" name="activities[0][end_time]" required
                                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <input type="text" name="activities[0][activity]"
                                            placeholder="Contoh: Mengerjakan Fitur X"
                                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
                                    </td>
                                    <td class="px-4 py-3 align-top text-center">
                                        <button type="button"
                                            class="text-red-500 hover:text-red-700 p-2 rounded-lg hover:bg-red-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                            disabled>
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- SECTION 3: Action Buttons --}}
                <div class="mt-6 flex items-center justify-end gap-3">
                    <a href="{{ route('profile.show', ['tab' => 'logbooks']) }}"
                        class="px-5 py-2.5 rounded-lg text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    {{-- Simpan Draft: status tetap 'draft' --}}
                    <button type="submit" name="action" value="draft"
                        class="px-5 py-2.5 rounded-lg text-sm font-medium text-gray-700 bg-white border border-gray-300 cursor-pointer hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-gray-100 transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                        </svg>
                        Simpan Draft
                    </button>
                    {{-- Submit: status berubah 'submitted', dikirim ke dosen --}}
                    <button type="submit" name="action" value="submit"
                        class="px-5 py-2.5 rounded-lg text-sm font-medium text-white bg-blue-700 border-none cursor-pointer hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-100 transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                        Submit ke Dosen
                    </button>
                </div>

            </form>


        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const tbody = document.getElementById('tableBody');
                const addRowBtn = document.getElementById('addRowBtn');
                const startDateInput = document.getElementById('startDate');
                const endDateInput = document.getElementById('endDate');
                let rowCount = 1;

                function syncLogbookDateRange() {
                    const dates = Array.from(tbody.querySelectorAll('input[type="date"]'))
                        .map(input => input.value)
                        .filter(Boolean)
                        .sort();

                    startDateInput.value = dates[0] || '';
                    endDateInput.value = dates[dates.length - 1] || '';
                }

                // Fungsi tambah baris
                addRowBtn.addEventListener('click', function () {
                    const tr = document.createElement('tr');
                    tr.className = 'border-b border-gray-100 last:border-0 hover:bg-gray-50/50 transition-colors';

                    tr.innerHTML = `
                        <td class="px-4 py-3 align-top">
                            <input type="date" name="activities[${rowCount}][date]" required
                                class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
                        </td>
                        <td class="px-4 py-3 align-top">
                            <input type="time" name="activities[${rowCount}][start_time]" required
                                class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
                        </td>
                        <td class="px-4 py-3 align-top">
                            <input type="time" name="activities[${rowCount}][end_time]" required
                                class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
                        </td>
                        <td class="px-4 py-3 align-top">
                            <input type="text" name="activities[${rowCount}][activity]"
                                placeholder="Contoh: Mengerjakan Fitur X"
                                class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
                        </td>
                        <td class="px-4 py-3 align-top text-center">
                            <button type="button" class="remove-row-btn text-red-500 hover:text-red-700 p-2 rounded-lg hover:bg-red-50 transition-colors">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </td>
                    `;

                    tbody.appendChild(tr);
                    rowCount++;
                    updateDeleteButtons();
                    syncLogbookDateRange();
                });

                tbody.addEventListener('change', function (e) {
                    if (e.target.matches('input[type="date"]')) {
                        syncLogbookDateRange();
                    }
                });

                // Event delegation untuk tombol hapus baris
                tbody.addEventListener('click', function (e) {
                    const btn = e.target.closest('.remove-row-btn');
                    if (btn && !btn.disabled) {
                        btn.closest('tr').remove();
                        updateDeleteButtons();
                        syncLogbookDateRange();
                    }
                });

                // Fungsi untuk disable tombol hapus jika hanya ada 1 baris
                function updateDeleteButtons() {
                    const rows = tbody.querySelectorAll('tr');
                    const deleteBtns = tbody.querySelectorAll('button');

                    if (rows.length === 1) {
                        deleteBtns[0].disabled = true;
                        deleteBtns[0].classList.add('opacity-50', 'cursor-not-allowed');
                    } else {
                        deleteBtns.forEach(btn => {
                            btn.disabled = false;
                            btn.classList.remove('opacity-50', 'cursor-not-allowed');
                        });
                    }
                }

                syncLogbookDateRange();
            });
        </script>
    @endpush
@endsection
