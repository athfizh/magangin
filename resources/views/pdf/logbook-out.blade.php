<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        /* Atur margin atas untuk memberi ruang kop surat */
        @page {
            margin-top: 190px;
            margin-bottom: 60px;
            margin-left: 2cm;
            margin-right: 2cm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12px;
        }

        /* Kop surat muncul di setiap halaman */
        header {
            position: fixed;
            top: -180px;
            left: 0;
            right: 0;
            height: 140px;
        }

        /* Nomor halaman di footer */
        footer {
            position: fixed;
            bottom: -30px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
        }

        .kop-wrapper {
            display: table;
            width: 100%;
            border-bottom: 2px solid black;
            padding-bottom: 6px;
        }

        .kop-logo-cell {
            display: table-cell;
            width: 90px;
            vertical-align: middle;
            text-align: center;
        }

        .kop-logo {
            width: 115px;
            height: 115px;
        }

        .kop-text-cell {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
        }

        .kop-text-cell h3 {
            font-size: 16px;
            width: 70%;
            margin: 0 auto;
            font-weight: normal;

        }

        .kop-text-cell h2 {
            font-size: 14px;
            margin: 2px 0;
            font-weight: normal;
        }

        .kop-text-cell h1 {
            font-size: 15px;
            margin: 2px 0;
            font-weight: bold;
        }

        .kop-text-cell p {
            font-size: 11px;
            margin: 1px 0;
        }

        /* Counter halaman otomatis */
        .page-number:after {
            content: counter(page);
        }

        .page-total:after {
            content: counter(pages);
        }
    </style>
</head>

<body>

    <!-- KOP SURAT (muncul di setiap halaman) -->
    <header>
        <div class="kop-wrapper">
            <div class="kop-logo-cell">
                <img class="kop-logo" src="{{ public_path('images/logo-logbook-polinema.png') }}" alt="Logo">
            </div>
            <div class="kop-text-cell">
                <h3>KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</h3>
                <h2>POLITEKNIK NEGERI MALANG</h2>
                <h1>JURUSAN TEKNOLOGI INFORMASI</h1>
                <p>Jalan Soekarno Hatta Nomor 9 Jatimulyo, Lowokwaru, Malang 65141</p>
                <p>Telepon (0341) 404424, 404425 | Faksimile (0341) 404420</p>
                <p>Laman www.polinema.ac.id</p>
            </div>
        </div>
    </header>

    <!-- FOOTER dengan nomor halaman -->
    <!-- <footer>
        Halaman <span class="page-number"></span> / <span class="page-total"></span>
    </footer> -->

    <!-- KONTEN UTAMA -->
    <main style="margin-top: -40px; ">
        <h2 style="text-align:center; font-size: 16px; margin-bottom: 25px;">
            LOG BOOK KEGIATAN<br>PROGRAM MAGANG
        </h2>

        <!-- Data mahasiswa -->
        <table style="width: 100%; margin-bottom: 16px; border-collapse: collapse; margin-bottom: 15px;">
            <tr>
                <td style="width: 30%; font-size: 14px; padding: 6px 8px;">Nama</td>
                <td style="width: 70%; font-size: 14px; padding: 6px 8px;">: {{ $profile->full_name }}</td>
            </tr>
            <tr>
                <td style="font-size: 14px; padding: 6px 8px;">NIM</td>
                <td style="font-size: 14px; padding: 6px 8px;">: {{ $profile->nim }}</td>
            </tr>
            <tr>
                <td style="font-size: 14px; padding: 6px 8px;">Program Studi</td>
                <td style="font-size: 14px; padding: 6px 8px;">: {{ $profile->program_studi }}</td>
            </tr>
            <tr>
                <td style="font-size: 14px; padding: 6px 8px;">Nama Mitra</td>
                <td style="font-size: 14px; padding: 6px 8px;">:
                    {{ $logbook->application->vacancy->mitra->name ?? '-' }}
                </td>
            </tr>
        </table>

        <!-- Tabel kegiatan -->
        <table border="1" cellpadding="6" cellspacing="0" style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#f0f0f0; font-weight:bold; text-align:center; font-size: 14px;">
                    <th style="width: 25%;">Hari, Tanggal</th>
                    <th style="width: 15%;">Jam Masuk</th>
                    <th style="width: 15%;">Jam Pulang</th>
                    <th style="width: 45%;">Kegiatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activities as $item)
                    <tr>
                        <td style="text-align:center; font-size: 13px; padding: 8px 4px">
                            {{ \Carbon\Carbon::parse($item->date)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                        </td>
                        <td style="text-align:center; font-size: 13px; padding: 8px 4px">
                            {{ \Carbon\Carbon::parse($item->start_time)->format('H:i') }}
                        </td>
                        <td style="text-align:center; font-size: 13px; padding: 8px 4px">
                            {{ \Carbon\Carbon::parse($item->end_time)->format('H:i') }}
                        </td>
                        <td style="font-size: 13px; padding: 6px 6px">{{ $item->activity }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center; color:#888;">Belum ada aktivitas tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top: 40px; margin-bottom: 45px; display: table; width: 100%;">
            <!-- Kolom 1: Pembimbing Lapangan (kiri) -->
            <div style="display: table-cell; width: 33%; text-align: center; vertical-align: top;">
            </div>

            <!-- Kolom 2: Mengetahui (tengah) -->
            <div style="display: table-cell; width: 33%; text-align: center; vertical-align: top;">

            </div>

            <!-- Kolom 3: Mahasiswa (kanan) -->
            <div style="display: table-cell; width: 33%; text-align: center; vertical-align: top;">
                <p style="font-size: 13px; margin: 0;">Mahasiswa,</p>
                <div style="height: 70px; display: flex; align-items: center; justify-content: center;">
                    @if($profile->signature_path)
                        <img src="{{ public_path('storage/' . $profile->signature_path) }}" alt="Tanda Tangan"
                            style="height: 60px; width: 120px; margin-top: 5px; margin-bottom: 5px;">
                    @endif
                </div>
                <p style="font-size: 13px; margin: 4px 0 0 0;">{{ $profile->full_name }}</p>
            </div>

        </div>
        <div style="margin-top: 40px; display: table; width: 100%;">
            <!-- Kolom 1: Pembimbing Lapangan (kiri) -->
            <div style="display: table-cell; width: 33%; text-align: center; vertical-align: top;">
                <p style="font-size: 13px; margin: 0;">Pembimbing Lapangan,</p>
                <div style="height: 70px; display: flex; align-items: center; justify-content: center;">
                    @if($logbook->mentor_approved_at)
                        @if( $logbook->application->mentor && $logbook->application->mentor->signature_path)
                            <img src="{{ public_path('storage/' . $logbook->application->mentor->signature_path) }}"
                                alt="Tanda Tangan Pembimbing Lapangan"
                                style="height: 60px; width: 120px; margin-top: 5px; margin-bottom: 5px;">
                        @else
                            <span style="font-style: italic; font-size: 13px; margin-top: 25px;">Disetujui</span>
                        @endif
                    @endif
                </div>
                <p style="font-size: 13px; margin: 4px 0 0 0;">{{ $logbook->application->mentor->full_name ?? '...' }}
                </p>
            </div>

            <!-- Kolom 2: Mengetahui (tengah) -->
            <div style="display: table-cell; width: 33%; text-align: center; vertical-align: top;">
                <p style="font-size: 13px; margin-top: -25px;">Mengetahui,</p>
            </div>

            <!-- Kolom 3: Dosen Pembimbing (kanan) -->
            <div style="display: table-cell; width: 33%; text-align: center; vertical-align: top;">
                <p style="font-size: 13px; margin: 0;">Dosen Pembimbing,</p>
                <div style="height: 70px; display: flex; align-items: center; justify-content: center;">
                    @if($logbook->dosen_approved_at)
                        @if($logbook->application->lecturer && $logbook->application->lecturer->signature_path)
                            <img src="{{ public_path('storage/' . $logbook->application->lecturer->signature_path) }}"
                                alt="Tanda Tangan Dosen Pembimbing"
                                style="height: 60px; width: 120px; margin-top: 5px; margin-bottom: 5px;">
                        @else
                            <span style="font-style: italic; font-size: 13px; margin-top: 25px;">Disetujui</span>
                        @endif
                    @endif
                </div>
                <p style="font-size: 13px; margin: 4px 0 0 0;">{{ $logbook->application->lecturer->full_name ?? '...' }}
                </p>
            </div>

        </div>
    </main>

</body>

</html>