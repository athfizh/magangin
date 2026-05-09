<?php

namespace App\Filament\Koordinator\Resources\InternshipApplications\Pages;

use App\Filament\Koordinator\Resources\InternshipApplications\InternshipApplicationResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewInternshipApplication extends ViewRecord
{
    protected static string $resource = InternshipApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
