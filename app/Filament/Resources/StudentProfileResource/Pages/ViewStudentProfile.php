<?php

namespace App\Filament\Resources\StudentProfileResource\Pages;

use App\Filament\Resources\StudentProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Storage;

class ViewStudentProfile extends ViewRecord
{
    protected static string $resource = StudentProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('Edit Profil'),
        ];
    }

    /**
     * Bersihkan state preview jika path file di database sudah tidak ada di storage.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['photo_path'] = null;

        foreach (['cv_path', 'khs_path'] as $field) {
            if (blank($data[$field] ?? null)) {
                continue;
            }

            if (! Storage::disk('public')->exists($data[$field])) {
                $data[$field] = null;
            }
        }

        return $data;
    }
}
