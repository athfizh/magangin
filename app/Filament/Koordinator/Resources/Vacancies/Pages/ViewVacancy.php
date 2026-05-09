<?php

namespace App\Filament\Koordinator\Resources\Vacancies\Pages;

use App\Filament\Koordinator\Resources\Vacancies\VacancyResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewVacancy extends ViewRecord
{
    protected static string $resource = VacancyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
