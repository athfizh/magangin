<?php

namespace App\Filament\Resources\MentorResource\Pages;

use App\Filament\Resources\MentorResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewMentor extends ViewRecord
{
    protected static string $resource = MentorResource::class;

    /**
     * Aksi header di halaman view.
     *
     * @return array
     */
    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('Edit Mentor'),
        ];
    }
}
