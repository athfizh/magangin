<?php

namespace App\Filament\Koordinator\Resources\InternshipApplications\Pages;

use App\Filament\Koordinator\Resources\InternshipApplications\InternshipApplicationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateInternshipApplication extends CreateRecord
{
    protected static string $resource = InternshipApplicationResource::class;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
