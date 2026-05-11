<?php

namespace App\Filament\Mentor\Resources\Logbooks\Pages;

use App\Filament\Mentor\Resources\Logbooks\LogbookResource;
use Filament\Resources\Pages\ListRecords;

class ListLogbooks extends ListRecords
{
    protected static string $resource = LogbookResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
