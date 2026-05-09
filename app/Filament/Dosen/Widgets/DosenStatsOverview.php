<?php

namespace App\Filament\Dosen\Widgets;

use App\Models\Dosen;
use App\Models\InternshipApplication;
use App\Models\Logbook;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class DosenStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    /**
     * Statistik utama untuk dashboard Dosen Pembimbing.
     */
    protected function getStats(): array
    {
        $dosen = Dosen::where('user_id', Auth::id())->first();

        if (!$dosen) {
            return [
                Stat::make('Data Dosen', 'Tidak Ditemukan')
                    ->description('Profil dosen belum tersedia')
                    ->color('danger'),
            ];
        }

        $totalMahasiswa = InternshipApplication::where('lecturer_id', $dosen->id)
            ->where('status', 'accepted')
            ->count();

        $logbookNeedReview = Logbook::whereHas('application', fn($q) => $q->where('lecturer_id', $dosen->id))
            ->whereIn('status', ['submitted', 'revised'])
            ->count();

        $logbookApproved = Logbook::whereHas('application', fn($q) => $q->where('lecturer_id', $dosen->id))
            ->where('status', 'approved_by_dosen')
            ->count();

        $quotaSisa = $dosen->quota;

        return [
            Stat::make('Mahasiswa Bimbingan', $totalMahasiswa)
                ->description('Mahasiswa yang sedang dibimbing')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('success'),

            Stat::make('Logbook Perlu Direview', $logbookNeedReview)
                ->description($logbookNeedReview > 0 ? 'Menunggu tindakan Anda' : 'Semua sudah ditinjau')
                ->descriptionIcon('heroicon-m-clock')
                ->color($logbookNeedReview > 0 ? 'warning' : 'success'),

            Stat::make('Logbook Disetujui', $logbookApproved)
                ->description('Total logbook yang sudah disetujui')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('info'),

            Stat::make('Sisa Kuota Bimbingan', $quotaSisa)
                ->description('Slot mahasiswa yang masih tersedia')
                ->descriptionIcon('heroicon-m-user-plus')
                ->color($quotaSisa > 0 ? 'primary' : 'danger'),
        ];
    }
}
