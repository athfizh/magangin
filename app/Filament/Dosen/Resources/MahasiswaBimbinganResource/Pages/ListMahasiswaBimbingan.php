<?php

namespace App\Filament\Dosen\Resources\MahasiswaBimbinganResource\Pages;

use App\Filament\Dosen\Resources\MahasiswaBimbinganResource;
use Filament\Resources\Pages\ListRecords;

class ListMahasiswaBimbingan extends ListRecords
{
    protected static string $resource = MahasiswaBimbinganResource::class;

    /**
     * Tidak ada tombol Create — data read-only dari sistem.
     */
    protected function getHeaderActions(): array
    {
        return [];
    }
}
