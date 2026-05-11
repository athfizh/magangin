<?php

namespace App\Filament\Mentor\Resources\Logbooks\Pages;

use App\Filament\Mentor\Resources\Logbooks\LogbookResource;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditLogbook extends EditRecord
{
    protected static string $resource = LogbookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
