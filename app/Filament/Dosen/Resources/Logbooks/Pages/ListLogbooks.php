<?php

namespace App\Filament\Dosen\Resources\Logbooks\Pages;

use App\Filament\Dosen\Resources\Logbooks\LogbookResource;
use Filament\Resources\Pages\ListRecords;

class ListLogbooks extends ListRecords
{
    protected static string $resource = LogbookResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
