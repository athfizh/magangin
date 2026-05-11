<?php

namespace App\Filament\Resources\MitraResource\Pages;

use App\Filament\Resources\MitraResource;
use Filament\Resources\Pages\ListRecords;

class ListMitras extends ListRecords
{
    protected static string $resource = MitraResource::class;

    /**
     * Judul halaman daftar mitra.
     *
     * @return string
     */
    public function getTitle(): string
    {
        return 'Daftar Mitra';
    }

    /**
     * Deskripsi tabel.
     *
     * @return string
     */
    public function getTableDescription(): string
    {
        return 'Menampilkan daftar mitra/perusahaan yang bermitra dengan Jurusan Teknologi Informasi.';
    }
}
