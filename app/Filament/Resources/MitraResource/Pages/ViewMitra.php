<?php

namespace App\Filament\Resources\MitraResource\Pages;

use App\Filament\Resources\MitraResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewMitra extends ViewRecord
{
    protected static string $resource = MitraResource::class;

    /**
     * Aksi header halaman view.
     *
     * @return array
     */
    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('Edit Mitra'),
        ];
    }

    /**
     * Kosongkan state logo lama agar halaman view tidak memuat FileUpload preview.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['logo'] = null;

        return $data;
    }
}
