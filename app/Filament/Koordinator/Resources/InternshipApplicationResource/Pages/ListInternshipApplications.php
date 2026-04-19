<?php

namespace App\Filament\Koordinator\Resources\InternshipApplicationResource\Pages;

use App\Filament\Koordinator\Resources\InternshipApplicationResource;
use Filament\Resources\Pages\ListRecords;

class ListInternshipApplications extends ListRecords
{
    protected static string $resource = InternshipApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Kosong, karena tidak boleh ada tombol Create
        ];
    }
}
