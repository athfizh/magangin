<?php

namespace App\Filament\Koordinator\Resources\Mentors\Pages;

use App\Filament\Koordinator\Resources\Mentors\MentorResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class CreateMentor extends CreateRecord
{
    protected static string $resource = MentorResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $baseUsername = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $data['full_name']));
        $username = $baseUsername . rand(1000, 9999);

        $user = User::create([
            'username' => $username,
            'password' => Hash::make($data['full_name'] . 'secret'),
            'role' => 'mentor',
            'is_active' => true,
        ]);

        $data['user_id'] = $user->id;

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

                        Storage::disk('public')->put($filePath, $imageData);
                        $data['signature_path'] = $filePath;
                    }
                }
            }
        }

        unset($data['signature_data']);

        return $data;
    }
}
