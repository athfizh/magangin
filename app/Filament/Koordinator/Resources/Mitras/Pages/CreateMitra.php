<?php

namespace App\Filament\Koordinator\Resources\Mitras\Pages;

use App\Filament\Koordinator\Resources\Mitras\MitraResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use App\Models\Mitra;
use App\Models\Mentor;
use App\Models\User;


class CreateMitra extends CreateRecord
{
    protected static string $resource = MitraResource::class;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            $mentors = $data['mentors'] ?? [];

            unset($data['mentors']);

            // CREATE MITRA FIRST, so we can get the ID
            $mitra = Mitra::create($data);

            foreach ($mentors as $mentorData) {

                // Create USER FIRST
                $user = User::create([
                    'username' => $mentorData['full_name'],
                    'password' => Hash::make($mentorData['full_name'] . 'secret'),
                    'role' => 'mentor',
                    'is_active' => true,
                ]);

                // Create MENTOR linked to user
                $user->mentor()->create([
                    'user_id' => $user->id,
                    'mitra_id' => $mitra->id,
                    'full_name' => $mentorData['full_name'],
                ]);
            }

            return $mitra;
        });
    }
}
