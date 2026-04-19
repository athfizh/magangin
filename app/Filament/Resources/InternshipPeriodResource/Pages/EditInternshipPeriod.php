<?php

namespace App\Filament\Resources\InternshipPeriodResource\Pages;

use App\Filament\Resources\InternshipPeriodResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInternshipPeriod extends EditRecord
{
    protected static string $resource = InternshipPeriodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
