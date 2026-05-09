<?php

namespace App\Filament\Mentor\Widgets;

use App\Models\InternshipApplication;
use App\Models\Logbook;
use App\Models\Mentor;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class MentorStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    /**
     * Statistik utama untuk dashboard Mentor.
     */
    protected function getStats(): array
    {
        $mentor = Mentor::where('user_id', Auth::id())->first();

        if (!$mentor) {
            return [
                Stat::make('Data Mentor', 'Tidak Ditemukan')
                    ->description('Profil mentor belum tersedia')
                    ->color('danger'),
            ];
        }

        $totalMahasiswa = InternshipApplication::where('mentor_id', $mentor->id)
            ->where('status', 'accepted')
            ->count();

        $logbookNeedReview = Logbook::whereHas('application', fn($q) => $q->where('mentor_id', $mentor->id))
            ->whereIn('status', ['submitted', 'revised'])
            ->count();

        $logbookApproved = Logbook::whereHas('application', fn($q) => $q->where('mentor_id', $mentor->id))
            ->where('status', 'approved_by_mentor')
            ->count();

        $logbookRejected = Logbook::whereHas('application', fn($q) => $q->where('mentor_id', $mentor->id))
            ->where('status', 'rejected')
            ->count();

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
                ->description('Total logbook yang Anda setujui')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('info'),

            Stat::make('Logbook Ditolak', $logbookRejected)
                ->description('Total logbook yang ditolak')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color($logbookRejected > 0 ? 'danger' : 'gray'),
        ];
    }
}
