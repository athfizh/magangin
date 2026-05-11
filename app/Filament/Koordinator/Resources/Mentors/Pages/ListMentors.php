<?php

namespace App\Filament\Koordinator\Resources\Mentors\Pages;

use App\Filament\Koordinator\Resources\Mentors\MentorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMentors extends ListRecords
{
    protected static string $resource = MentorResource::class;

    protected function getHeaderActions(): array
    {
        return [

        ];
    }
}
