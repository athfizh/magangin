<?php

namespace App\Filament\Koordinator\Resources\Mitras\Pages;

use App\Filament\Koordinator\Resources\Mitras\MitraResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use App\Models\Mitra;
use App\Models\Mentor;
use App\Models\User;

class EditMitra extends EditRecord
{
    protected static string $resource = MitraResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }

    protected function getRedirectUrl(): string|null
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['logo'] = null;

        $data['mentors'] = $this->record->mentors->map(function ($mentor) {
            return [
                'id' => $mentor->id,
                'full_name' => $mentor->full_name,
            ];
        })->toArray();

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data) {
            $mentorsData = $data['mentors'] ?? [];

            unset($data['mentors']);

            if (blank($data['logo'] ?? null)) {
                unset($data['logo']);
            }

            $record->update($data);

            $existingMentorIds = [];

            foreach ($mentorsData as $mentorData) {

                // update existing mentor
                if (!empty($mentorData['id'])) {

                    $mentor = Mentor::find($mentorData['id']);

                    if ($mentor) {

                        $mentor->update([
                            'full_name' => $mentorData['full_name'],
                        ]);

                        $mentor->user?->update([
                            'username' => $mentorData['full_name'],
                        ]);

                        $existingMentorIds[] = $mentor->id;
                    }

                } else {

                    // create new mentor + user
                    $user = User::create([
                        'username' => $mentorData['full_name'],
                        'password' => Hash::make(
                            $mentorData['full_name']
                        ),
                        'role' => 'mentor',
                        'is_active' => true,
                    ]);

                    $mentor = Mentor::create([
                        'user_id' => $user->id,
                        'mitra_id' => $record->id,
                        'full_name' => $mentorData['full_name'],
                    ]);

                    $existingMentorIds[] = $mentor->id;
                }
            }

            // delete mentors that was deleted
            $record->mentors()
                ->whereNotIn('id', $existingMentorIds)
                ->get()
                ->each(function ($mentor) {

                    $mentor->user?->delete();

                    $mentor->delete();
                });

            return $record;
        });
    }

}
