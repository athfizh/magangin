<?php

namespace App\Filament\Resources\DosenResource\Pages;

use App\Filament\Resources\DosenResource;
use Filament\Resources\Pages\ListRecords;

class ListDosens extends ListRecords
{
    protected static string $resource = DosenResource::class;

    /**
     * Judul halaman daftar dosen.
     *
     * @return string
     */
    public function getTitle(): string
    {
        return 'Daftar Dosen Pembimbing';
    }

    /**
     * Deskripsi tabel di halaman daftar.
     *
     * @return string
     */
    public function getTableDescription(): string
    {
        return 'Menampilkan daftar dosen pembimbing yang terdaftar di Jurusan Teknologi Informasi.';
    }
}
