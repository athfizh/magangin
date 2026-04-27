<?php

namespace App\Filament\Dosen\Pages;

use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TagsInput;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use BackedEnum;

class EditProfile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationLabel = 'Profil';
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user';
    protected string $view = 'filament.dosen.pages.edit-profile';

    public ?array $data = [];

    public function mount(): void
    {
        $dosen = Auth::user()->dosen;

        if ($dosen) {
            $this->form->fill([
                'full_name' => $dosen->full_name,
                'nip' => $dosen->nip,
                'program_studi' => $dosen->program_studi,
                'skills' => $dosen->skills,
                'phone' => $dosen->phone,
                'quota' => $dosen->quota,
                'username' => $dosen->user->username,
            ]);
        }
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make("Data Dosen")->description("Perbarui informasi profil Anda.")->columns(2)->schema([
                    TextInput::make('full_name')
                        ->label('Nama Lengkap')
                        ->disabled(),
                    TextInput::make('nip')
                        ->label('NIP')
                        ->disabled(),
                    TextInput::make('program_studi')
                        ->label('Program Studi')
                        ->disabled(),
                    TextInput::make('quota')
                        ->label('Kuota Pembimbing')
                        ->disabled(),
                    TextInput::make('phone')
                        ->label('Nomor Telepon')
                        ->required(),
                    TagsInput::make('skills')
                        ->label('Keahlian')
                        ->suggestions([
                            'PHP',
                            'Python',
                            'Java',
                            'JavaScript',
                            'C++',
                            'C#',
                            'Laravel',
                            'React',
                            'Vue',
                        ])
                        ->required()
                        ->columnSpanFull(),

                ]),
                Section::make("Keamanan Akun")->columns(2)->schema([
                    TextInput::make('username')
                        ->label('Username')
                        ->disabled(),
                    TextInput::make('password')
                        ->label('Password Baru')
                        ->password()
                        ->revealable()
                ])
            ])
            ->statePath('data');

    }

    public function save(): void
    {
        $data = $this->form->getState();

        $dosen = Auth::user()->dosen;

        if ($dosen) {
            $dosen->update([
                'phone' => $data['phone'] ?? $dosen->phone,
                'skills' => $data['skills'] ?? $dosen->skills,
            ]);

            $user = $dosen->user;
            if (!empty($data['password'])) {
                $user->update([
                    'password' => Hash::make($data['password']),
                ]);
            }

            Notification::make()
                ->success()
                ->title('Profil berhasil diperbarui')
                ->send();
        }
    }
}
