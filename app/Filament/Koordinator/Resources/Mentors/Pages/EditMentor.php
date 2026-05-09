<?php

namespace App\Filament\Koordinator\Resources\Mentors\Pages;

use App\Filament\Koordinator\Resources\Mentors\MentorResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditMentor extends EditRecord
{
    protected static string $resource = MentorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (!empty($data['signature_path'])) {
            $data['signature_data'] = \Illuminate\Support\Facades\Storage::disk('public')->url($data['signature_path']);
        }
        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (!empty($data['signature_data'])) {
            $base64Image = $data['signature_data'];
            if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
                $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);
                $type = strtolower($type[1]);

                if (in_array($type, ['png', 'jpg', 'jpeg', 'gif', 'svg'])) {
                    $base64Image = str_replace(' ', '+', $base64Image);
                    $imageData = base64_decode($base64Image);

                    if ($imageData !== false) {
                        $fileName = 'signature_' . time() . '.' . $type;
                        $filePath = 'mentors/signatures/' . $fileName;

                        if ($this->record->signature_path) {
                            \Illuminate\Support\Facades\Storage::disk('public')->delete($this->record->signature_path);
                        }

                        \Illuminate\Support\Facades\Storage::disk('public')->put($filePath, $imageData);
                        $data['signature_path'] = $filePath;
                    }
                }
            }
        }

        unset($data['signature_data']);

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function afterSave(): void
    {
        $record = $this->getRecord();
        
        if ($record->user && $record->wasChanged('full_name')) {
            $baseUsername = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $record->full_name));
            $username = $baseUsername . rand(1000, 9999);
            
            // Pastikan username unik sebelum update
            while (\App\Models\User::where('username', $username)->where('id', '!=', $record->user_id)->exists()) {
                $username = $baseUsername . rand(1000, 9999);
            }

            $record->user->update([
                'username' => $username,
            ]);
        }
    }
}
