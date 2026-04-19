<?php

namespace App\Filament\Resources\InternshipPeriodResource\Pages;

use App\Filament\Resources\InternshipPeriodResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInternshipPeriods extends ListRecords
{
    protected static string $resource = InternshipPeriodResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         Actions\CreateAction::make(),
    //     ];
    // }
}
