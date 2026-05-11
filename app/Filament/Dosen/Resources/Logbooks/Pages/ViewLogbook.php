<?php

namespace App\Filament\Dosen\Resources\Logbooks\Pages;

use App\Filament\Dosen\Resources\Logbooks\LogbookResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewLogbook extends ViewRecord
{
    protected static string $resource = LogbookResource::class;

    /**
     * Header actions: tombol cetak PDF logbook.
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak_pdf')
                ->label('Cetak PDF')
                ->icon(Heroicon::OutlinedPrinter)
                ->color('gray')
                ->url(fn () => route('logbooks.pdf', $this->getRecord()))
                ->openUrlInNewTab(),
        ];
    }
}

