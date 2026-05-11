<?php

namespace App\Filament\Koordinator\Resources\Mentors\Pages;

use App\Filament\Koordinator\Resources\Mentors\MentorResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewMentor extends ViewRecord
{
    protected static string $resource = MentorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
