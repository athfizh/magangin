<?php

namespace App\Filament\Koordinator\Resources\VacancyResource\Pages;

use App\Filament\Koordinator\Resources\VacancyResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions;

class ListVacancies extends ListRecords
{
    protected static string $resource = VacancyResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         Actions\CreateAction::make()
    //             ->label('Tambah Lowongan')
    //             ->icon('heroicon-o-plus'),
    //     ];
    // }
}
