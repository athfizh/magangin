<?php

namespace App\Filament\Resources\Logbooks\Pages;

use App\Filament\Resources\Logbooks\LogbookResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageLogbooks extends ManageRecords
{
    protected static string $resource = LogbookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Admin tidak perlu membuat logbook baru
        ];
    }
}
