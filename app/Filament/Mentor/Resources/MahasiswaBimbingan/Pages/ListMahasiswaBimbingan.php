<?php

namespace App\Filament\Mentor\Resources\MahasiswaBimbingan\Pages;

use App\Filament\Mentor\Resources\MahasiswaBimbingan\MahasiswaBimbinganResource;
use Filament\Resources\Pages\ListRecords;

class ListMahasiswaBimbingan extends ListRecords
{
    protected static string $resource = MahasiswaBimbinganResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
