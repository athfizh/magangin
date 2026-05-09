<?php

namespace App\Filament\Mentor\Resources\MahasiswaBimbingan\Pages;

use App\Filament\Mentor\Resources\MahasiswaBimbingan\MahasiswaBimbinganResource;
use Filament\Resources\Pages\ViewRecord;

class ViewMahasiswaBimbingan extends ViewRecord
{
    protected static string $resource = MahasiswaBimbinganResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
