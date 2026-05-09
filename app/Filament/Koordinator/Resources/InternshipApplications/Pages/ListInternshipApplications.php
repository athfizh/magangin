<?php

namespace App\Filament\Koordinator\Resources\InternshipApplications\Pages;

use App\Filament\Koordinator\Resources\InternshipApplications\InternshipApplicationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInternshipApplications extends ListRecords
{
    protected static string $resource = InternshipApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}
