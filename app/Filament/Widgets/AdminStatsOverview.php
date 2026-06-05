<?php

namespace App\Filament\Widgets;

use App\Models\Dosen;
use App\Models\Mitra;
use App\Models\StudentProfile;
use App\Models\Vacancy;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;
    protected function getStats(): array
    {
        $studentsCount = StudentProfile::count();
        $dosensCount = Dosen::count();
        $mitrasCount = Mitra::count();
        $vacanciesCount = Vacancy::count();

        return [
            Stat::make('Total Mahasiswa', $studentsCount)
                ->description('Data profil mahasiswa terdaftar')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('primary'),
            Stat::make('Total Dosen', $dosensCount)
                ->description('Dosen pembimbing terdaftar')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),
            Stat::make('Total Mitra', $mitrasCount)
                ->description('Perusahaan mitra terdaftar')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('info'),
            Stat::make('Total Lowongan', $vacanciesCount)
                ->description('Lowongan magang terdaftar')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('warning'),
        ];
    }
}
