<?php

namespace App\Filament\Resources\MentorResource\Pages;

use App\Filament\Resources\MentorResource;
use Filament\Resources\Pages\ListRecords;

class ListMentors extends ListRecords
{
    protected static string $resource = MentorResource::class;

    /**
     * Judul halaman daftar mentor.
     *
     * @return string
     */
    public function getTitle(): string
    {
        return 'Daftar Mentor';
    }

    /**
     * Deskripsi tabel di halaman daftar.
     *
     * @return string
     */
    public function getTableDescription(): string
    {
        return 'Menampilkan daftar mentor dari mitra/perusahaan yang terdaftar di sistem.';
    }
}
