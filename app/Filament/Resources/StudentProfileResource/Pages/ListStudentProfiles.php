<?php

namespace App\Filament\Resources\StudentProfileResource\Pages;

use App\Filament\Resources\StudentProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStudentProfiles extends ListRecords
{
    protected static string $resource = StudentProfileResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         Actions\CreateAction::make()->label('Tambah Mahasiswa'),
    //     ];
    // }

    public function getTitle(): string
    {
        return 'Daftar Mahasiswa';
    }
    public function getTableDescription(): string
    {
        return 'Menampilkan daftar mahasiswa aktif Jurusan Teknologi Informasi beserta informasi akademik dan akun.';
    }
}
