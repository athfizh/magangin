<?php

namespace App\Filament\Resources\InternshipPeriodResource\Pages;

use App\Filament\Resources\InternshipPeriodResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateInternshipPeriod extends CreateRecord
{
    protected static string $resource = InternshipPeriodResource::class;
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
