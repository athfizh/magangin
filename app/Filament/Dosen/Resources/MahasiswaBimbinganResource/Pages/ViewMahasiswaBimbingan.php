<?php

namespace App\Filament\Dosen\Resources\MahasiswaBimbinganResource\Pages;

use App\Filament\Dosen\Resources\MahasiswaBimbinganResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Actions\Action;

class ViewMahasiswaBimbingan extends ViewRecord
{
    protected static string $resource = MahasiswaBimbinganResource::class;

    /**
     * Header actions — hanya tombol kembali ke daftar.
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Kembali ke Daftar')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(MahasiswaBimbinganResource::getUrl('index')),
        ];
    }
}
