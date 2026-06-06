<?php

namespace App\Filament\Resources\Logbooks\Pages;

use App\Filament\Resources\Logbooks\LogbookResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\ViewRecord;

class ViewLogbook extends ViewRecord
{
    protected static string $resource = LogbookResource::class;

    /**
     * Aksi header pada halaman detail logbook admin.
     */
    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
