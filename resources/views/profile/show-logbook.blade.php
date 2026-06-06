@extends('layouts.main')
@section('title', $editable ? 'Edit Logbook' : 'Detail Logbook')

@php
    function getJurusanNameShow($name): string
    {
        return match ($name) { 'TI' => 'Teknik Informatika', 'SIB' => 'Sistem Informasi Bisnis', 'PPLS' => 'Pengembangan Piranti Lunak Situs', default => '-'};
    }
    $statusMap = [
        'draft' => ['label' => 'Draft', 'dot' => 'bg-gray-400', 'badge' => 'bg-gray-100 text-gray-600 border-gray-200'],
        'submitted' => ['label' => 'Dikirim', 'dot' => 'bg-amber-500', 'badge' => 'bg-amber-50 text-amber-700 border-amber-200'],
        'revised' => ['label' => 'Revisi Dikirim', 'dot' => 'bg-amber-500', 'badge' => 'bg-amber-50 text-amber-700 border-amber-200'],
        'approved_by_dosen' => ['label' => 'Disetujui', 'dot' => 'bg-emerald-500', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
        'approved_by_mentor' => ['label' => 'Disetujui', 'dot' => 'bg-emerald-500', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
        'rejected' => ['label' => 'Ditolak', 'dot' => 'bg-red-500', 'badge' => 'bg-red-50 text-red-700 border-red-200'],
    ];
    $s = $statusMap[$logbook->status] ?? $statusMap['draft'];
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
                    Kembali ke Log Books
                </a>
                <h1 class="text-3xl font-bold text-slate-900">
                    {{ $editable ? 'Edit Logbook' : 'Detail Logbook' }}
                </h1>

                {{-- Banner read-only --}}
                @if(!$editable)
                    <div
                        class="mt-4 flex items-center gap-3 px-4 py-3 rounded-lg bg-blue-50 border border-blue-200 text-sm text-blue-700">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Logbook ini tidak dapat diedit karena statusnya <strong class="ml-1">{{ $s['label'] }}</strong>.
                        @if($logbook->status === 'approved_by_dosen')
                            Gunakan tombol <strong class="ml-1">Print</strong> untuk mencetak.
                        @endif
                    </div>
                @endif
                @if($logbook->status === 'rejected' && $logbook->rejection_notes)
                    <div
                        class="mt-3 flex items-start gap-3 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">
                        <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div><strong>Catatan penolakan:</strong> {{ $logbook->rejection_notes }}</div>
                    </div>
                @endif

                @if(session('error'))
                    <div
                        class="mt-4 flex items-start gap-3 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">
                        <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif
            </div>

            <!-- Form Delete dan form Update harus berada di level yang sama, tidak boleh ada yang bersarang -->
            @if($editable)
                <form action="{{ route('profile.logbooks.destroy', $logbook->id) }}" method="POST" id="deleteForm">
                    @csrf
                    @method('DELETE')
                </form>

                <form action="{{ route('profile.logbooks.update', $logbook->id) }}" method="POST" id="logbookForm">
                    @csrf
                    @method('PUT')
            @endif

                {{-- SECTION 1: Informasi Dasar --}}
                <div class="flex items-center gap-3 bg-gray-50 py-6 border border-gray-200 px-6 rounded-t-lg">
                    <div class="flex items-center justify-center w-8 h-8 rounded-md bg-blue-100 text-blue-600 font-bold">1
                    </div>
                    <h2 class="text-base font-semibold text-slate-900">Informasi Dasar</h2>
                </div>

                <div class="p-6 border-l border-gray-200 border-r border-b rounded-b-lg bg-white">
                    <div class="flex gap-7 mb-6 pb-6 border-b border-gray-100">
                        <div class="flex items-center gap-4">
                            <span class="text-xs font-medium text-gray-500">Status Approval Dosen</span>
                            <div class="flex items-center gap-2 ">
                                <svg class="w-5 h-5 {{ $logbook->dosen_approved_at ? 'text-green-500' : 'text-gray-300' }}"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                <span
                                    class="text-xs font-semibold {{ $logbook->dosen_approved_at ? 'text-green-700' : 'text-gray-500' }} line-clamp-1 flex-1">
                                    {{ $logbook->dosen_approved_at ? 'Telah Disetujui' : 'Menunggu Approval' }}
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 border-l pl-5 border-gray-200">
                            <span class="text-xs font-medium text-gray-500">Status Approval Mentor</span>
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 {{ $logbook->mentor_approved_at ? 'text-green-500' : 'text-gray-300' }}"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                <span
                                    class="text-xs font-medium {{ $logbook->mentor_approved_at ? 'text-green-700' : 'text-gray-500' }} line-clamp-1 flex-1">
                                    {{ $logbook->mentor_approved_at ? 'Telah Disetujui' : 'Menunggu Approval' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2 flex gap-x-5">
                            <div class="w-full">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                                <input type="text" value="{{ $profile->full_name }}" disabled
                                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg cursor-not-allowed bg-gray-50 text-gray-900 outline-none">
                            </div>
                            <div class="w-full">
                                <label class="block text-sm font-medium text-gray-700 mb-2">NIM</label>
                                <input type="text" value="{{ $profile->nim }}" disabled
                                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg cursor-not-allowed bg-gray-50 text-gray-900 outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Program Studi</label>
                            <input type="text" value="{{ getJurusanNameShow($profile->program_studi) }}" disabled
                                class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg cursor-not-allowed bg-gray-50 text-gray-900 outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Mitra</label>
                            <input type="text" value="{{ $vacancy->mitra->name }}" disabled
                                class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg cursor-not-allowed bg-gray-50 text-gray-900 outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                            @if($editable)
                                <input type="date" name="start_date" id="startDate" readonly
                                    value="{{ $logbook->start_date->format('Y-m-d') }}"
                                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-gray-50 text-gray-900 outline-none cursor-not-allowed">
                                <p class="mt-1.5 text-xs text-gray-500">Otomatis dari tanggal aktivitas paling awal.</p>
                            @else
                                <input type="text" value="{{ $logbook->start_date->isoFormat('D MMMM YYYY') }}" disabled
                                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg cursor-not-allowed bg-gray-50 text-gray-900 outline-none">
                            @endif
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
                            @if($editable)
                                <input type="date" name="end_date" id="endDate" readonly value="{{ $logbook->end_date->format('Y-m-d') }}"
                                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-gray-50 text-gray-900 outline-none cursor-not-allowed">
                                <p class="mt-1.5 text-xs text-gray-500">Otomatis dari tanggal aktivitas paling akhir.</p>
                            @else
                                <input type="text" value="{{ $logbook->end_date->isoFormat('D MMMM YYYY') }}" disabled
                                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg cursor-not-allowed bg-gray-50 text-gray-900 outline-none">
                            @endif
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <div
                                class="px-4 py-2.5 border border-gray-200 rounded-lg bg-gray-50 text-sm font-medium cursor-not-allowed inline-flex items-center gap-2 w-full">
                                <span class="w-2 h-2 rounded-full {{ $s['dot'] }}"></span>
                                {{ $s['label'] }}
                            </div>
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
                    @if($editable)
                        <button type="button" id="addRowBtn"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-blue-700 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            Tambah Baris
                        </button>
                    @endif
                </div>

                <div class="p-6 bg-white border-r border-b border-l border-gray-200 rounded-b-lg">
                    @if($editable)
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
                    @endif
                    <div class="overflow-x-auto border border-gray-200 rounded-xl bg-white">
                        <table class="w-full text-left border-collapse" id="activitiesTable">
                            <thead>
                                <tr class="bg-gray-50 text-sm text-gray-500 border-b border-gray-200">
                                    <th class="px-4 py-3 font-medium w-52">Hari, Tanggal</th>
                                    <th class="px-4 py-3 font-medium w-32">Jam Masuk</th>
                                    <th class="px-4 py-3 font-medium w-32">Jam Pulang</th>
                                    <th class="px-4 py-3 font-medium">Deskripsi Aktivitas</th>
                                    @if($editable)
                                        <th class="px-4 py-3 font-medium w-16 text-center">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                @forelse($logbook->activities as $i => $activity)
                                    @if($editable)
                                        <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50/50 transition-colors">
                                            <td class="px-4 py-3 align-top">
                                                <input type="date" name="activities[{{ $i }}][date]" required
                                                    value="{{ \Carbon\Carbon::parse($activity->date)->format('Y-m-d') }}"
                                                    class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
                                            </td>
                                            <td class="px-4 py-3 align-top">
                                                <input type="time" name="activities[{{ $i }}][start_time]" required
                                                    value="{{ \Carbon\Carbon::parse($activity->start_time)->format('H:i') }}"
                                                    class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
                                            </td>
                                            <td class="px-4 py-3 align-top">
                                                <input type="time" name="activities[{{ $i }}][end_time]" required
                                                    value="{{ \Carbon\Carbon::parse($activity->end_time)->format('H:i') }}"
                                                    class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
                                            </td>
                                            <td class="px-4 py-3 align-top">
                                                <input type="text" name="activities[{{ $i }}][activity]"
                                                    value="{{ $activity->activity }}" placeholder="Contoh: Mengerjakan Fitur X"
                                                    class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
                                            </td>
                                            <td class="px-4 py-3 align-top text-center">
                                                <button type="button"
                                                    class="remove-row-btn text-red-500 hover:text-red-700 p-2 rounded-lg hover:bg-red-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                                    {{ $loop->first && $loop->last ? 'disabled' : '' }}>
                                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                        stroke-width="1.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    @else
                                        {{-- Read-only row --}}
                                        <tr class="border-b border-gray-100 last:border-0">
                                            <td class="px-4 py-3 text-sm text-gray-700">
                                                {{ \Carbon\Carbon::parse($activity->date)->isoFormat('ddd, D MMM YYYY') }}
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-700">
                                                {{ \Carbon\Carbon::parse($activity->start_time)->format('H:i') }}
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-700">
                                                {{ \Carbon\Carbon::parse($activity->end_time)->format('H:i') }}
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-700">{{ $activity->activity ?: '-' }}</td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="{{ $editable ? 5 : 4 }}"
                                            class="px-4 py-8 text-center text-sm text-gray-400 italic">
                                            Belum ada entri aktivitas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="mt-6 flex items-center justify-end gap-3">
                    {{-- Tombol hapus: terikat ke #deleteForm di atas (di luar form update) via atribut form= --}}
                    @if($editable)
                        <button type="submit" form="deleteForm"
                            onclick="return confirm('Apakah Anda yakin ingin menghapus logbook ini? Data aktivitas di dalamnya juga akan terhapus.')"
                            class="px-5 py-2.5 rounded-lg text-sm font-medium text-red-600 bg-white border border-red-200 hover:bg-red-50 hover:border-red-300 transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Hapus Logbook
                        </button>
                    @endif

                    <a href="{{ route('profile.show', ['tab' => 'logbooks']) }}"
                        class="px-5 py-2.5 rounded-lg text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 transition-colors">
                        {{ $editable ? 'Batal' : 'Kembali' }}
                    </a>
                    @if(!$editable)
                        <a href="{{ route('logbooks.pdf', $logbook) }}" target="_blank"
                            class="px-5 py-2.5 rounded-lg text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Print / Unduh PDF
                        </a>

                    @else
                        @if($logbook->status !== 'rejected')
                            <button type="submit" name="action" value="draft"
                                class="px-5 py-2.5 rounded-lg text-sm font-medium text-gray-700 bg-white border border-gray-300 cursor-pointer hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-gray-100 transition-all flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                </svg>
                                Simpan Draft
                            </button>
                        @endif
                        <button type="submit" name="action" value="submit"
                            class="px-5 py-2.5 rounded-lg text-sm font-medium text-white bg-blue-700 border-none cursor-pointer hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-100 transition-all flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                            Submit ke Dosen
                        </button>
                    @endif
                </div>

                @if($editable)
                    </form>
                @endif

        </div>
    </div>

    @push('styles')
        <style>
            @media print {

                nav,
                header,
                .no-print {
                    display: none !important;
                }

                body {
                    background: white !important;
                }

                .bg-background {
                    background: white !important;
                    padding: 0 !important;
                }
            }
        </style>
    @endpush

    @if($editable)
        @push('scripts')


            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const tbody = document.getElementById('tableBody');
                    const addRowBtn = document.getElementById('addRowBtn');
                    const startDateInput = document.getElementById('startDate');
                    const endDateInput = document.getElementById('endDate');
                    let rowCount = {{ $logbook->activities->count() }};

                    function syncLogbookDateRange() {
                        const dates = Array.from(tbody.querySelectorAll('input[type="date"]'))
                            .map(input => input.value)
                            .filter(Boolean)
                            .sort();

                        startDateInput.value = dates[0] || '';
                        endDateInput.value = dates[dates.length - 1] || '';
                    }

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
                                        <input type="text" name="activities[${rowCount}][activity]" placeholder="Contoh: Mengerjakan Fitur X"
                                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
                                    </td>
                                    <td class="px-4 py-3 align-top text-center">
                                        <button type="button"
                                            class="remove-row-btn text-red-500 hover:text-red-700 p-2 rounded-lg hover:bg-red-50 transition-colors">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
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

                    tbody.addEventListener('click', function (e) {
                        const btn = e.target.closest('.remove-row-btn');
                        if (btn && !btn.disabled) {
                            btn.closest('tr').remove();
                            updateDeleteButtons();
                            syncLogbookDateRange();
                        }
                    });

                    function updateDeleteButtons() {
                        const rows = tbody.querySelectorAll('tr');
                        const delBtns = tbody.querySelectorAll('.remove-row-btn');
                        delBtns.forEach(btn => {
                            btn.disabled = rows.length === 1;
                            btn.classList.toggle('opacity-50', rows.length === 1);
                            btn.classList.toggle('cursor-not-allowed', rows.length === 1);
                        });
                    }

                    updateDeleteButtons();
                    syncLogbookDateRange();
                });
            </script>
        @endpush
    @endif

@endsection
