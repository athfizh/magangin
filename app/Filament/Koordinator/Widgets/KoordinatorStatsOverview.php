<?php

namespace App\Filament\Koordinator\Widgets;

use App\Models\Vacancy;
use App\Models\InternshipApplication;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class KoordinatorStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $programStudi = Auth::user()?->dosen?->program_studi;

        $activeVacanciesCount = Vacancy::where('is_active', true)
            ->count();

        $totalApplications = InternshipApplication::query()
            ->forStudentProgramStudi($programStudi)
            ->count();

        $pendingApplications = InternshipApplication::query()
            ->forStudentProgramStudi($programStudi)
            ->where('status', 'pending')
            ->count();

        $mitrasCount = Vacancy::query()
            ->distinct('mitra_id')
            ->count('mitra_id');

        return [
            Stat::make('Total Lowongan Aktif', $activeVacanciesCount)
                ->description('Lowongan yang sedang dibuka')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('success'),
            
            Stat::make('Total Pelamar', $totalApplications)
                ->description('Keseluruhan pelamar')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),

            Stat::make('Pelamar Pending', $pendingApplications)
                ->description('Menunggu aksi persetujuan')
                ->descriptionIcon('heroicon-m-clock')
                ->color($pendingApplications > 0 ? 'warning' : 'success'),

            Stat::make('Mitra Terlibat', $mitrasCount)
                ->description('Perusahaan mitra aktif')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('primary'),
        ];
    }
}
