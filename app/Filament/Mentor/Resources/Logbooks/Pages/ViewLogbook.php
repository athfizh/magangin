<?php

namespace App\Filament\Mentor\Resources\Logbooks\Pages;

use App\Filament\Mentor\Resources\Logbooks\LogbookResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewLogbook extends ViewRecord
{
    protected static string $resource = LogbookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()->label('Review Logbook'),
        ];
    }
}
