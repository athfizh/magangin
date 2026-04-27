@extends('layouts.main')
@section('title', 'Buat Logbook Magang')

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


            <form action="#" method="POST" id="logbookForm">
                @csrf

                {{-- SECTION 1: Informasi Dasar --}}
                <div class="flex items-center gap-3  bg-gray-50 py-6 border border-gray-200 px-6 rounded-t-lg">
                    <div class="flex items-center justify-center w-8 h-8 rounded-md bg-blue-100 text-blue-600 font-bold">
                        1</div>
                    <h2 class="text-base font-semibold text-slate-900">Informasi Dasar</h2>
                </div>

                <div class="p-6 border-l border-gray-200 border-r border-b rounded-b-lg">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Judul Logbook <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="title" placeholder="Contoh: Laporan Minggu Ke-1 (Pengenalan Sistem)"
                                required
                                class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-white text-gray-900 outline-none transition-all hover:border-gray-300 focus:border-blue-600 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.08)]">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai <span
                                    class="text-red-500">*</span></label>
                            <input type="date" name="start_date" required
                                class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-white text-gray-900 outline-none transition-all hover:border-gray-300 focus:border-blue-600 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.08)]">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir <span
                                    class="text-red-500">*</span></label>
                            <input type="date" name="end_date" required
                                class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-white text-gray-900 outline-none transition-all hover:border-gray-300 focus:border-blue-600 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.08)]">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <div
                                class="px-4 py-2.5 border border-gray-200 rounded-lg bg-gray-50 text-sm text-gray-500 font-medium cursor-not-allowed inline-flex items-center gap-2 w-full">
                                <span class="w-2 h-2 rounded-full bg-gray-400"></span> Draft
                            </div>
                            <input type="hidden" name="status" value="draft">
                            <p class="text-xs text-gray-400 mt-1.5">Logbook baru akan selalu disimpan sebagai Draft
                                terlebih dahulu.</p>
                        </div>
                    </div>
                </div>

                {{-- SECTION 2: Daftar Aktivitas --}}
                <div class="mt-10 flex items-center justify-between gap-4 bg-gray-50 p-6 border rounded-t-lg border-gray-200">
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
                    <div class="overflow-x-auto border border-gray-200 rounded-xl bg-white">
                        <table class="w-full text-left border-collapse" id="activitiesTable">
                            <thead>
                                <tr class="bg-gray-50 text-sm text-gray-500 border-b border-gray-200">
                                    <th class="px-4 py-3 font-medium w-48">Tanggal</th>
                                    <th class="px-4 py-3 font-medium min-w-[300px]">Deskripsi Aktivitas</th>
                                    <th class="px-4 py-3 font-medium w-64">Tech Stack / Tools</th>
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
                                        <textarea name="activities[0][description]" rows="2"
                                            placeholder="Jelaskan apa yang Anda kerjakan..." required
                                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 resize-y"></textarea>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <input type="text" name="activities[0][tech_stack]"
                                            placeholder="Contoh: Laravel, Vue, Figma"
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
                    <button type="button" onclick="alert('Ini halaman dummy. Data berhasil disimpan sebagai Draft!')"
                        class="px-5 py-2.5 rounded-lg text-sm font-medium text-white bg-blue-700 border-none cursor-pointer hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-100 transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                        </svg>
                        Simpan Draft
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
                let rowCount = 1;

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
                                                                                                    <textarea name="activities[${rowCount}][description]" rows="2" placeholder="Jelaskan apa yang Anda kerjakan..." required
                                                                                                        class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 resize-y"></textarea>
                                                                                                </td>
                                                                                                <td class="px-4 py-3 align-top">
                                                                                                    <input type="text" name="activities[${rowCount}][tech_stack]" placeholder="Contoh: Laravel, Vue, Figma"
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
                });

                // Event delegation untuk tombol hapus baris
                tbody.addEventListener('click', function (e) {
                    const btn = e.target.closest('.remove-row-btn');
                    if (btn && !btn.disabled) {
                        btn.closest('tr').remove();
                        updateDeleteButtons();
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
            });
        </script>
    @endpush
@endsection