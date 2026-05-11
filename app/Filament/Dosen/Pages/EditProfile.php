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
use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\Placeholder;
use Illuminate\Support\HtmlString;
use Saade\FilamentAutograph\Forms\Components\SignaturePad;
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
                'signature_data' => $dosen->signature_path ? Storage::disk('public')->url($dosen->signature_path) : null,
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
                    SignaturePad::make('signature_data')
                        ->label('Perbarui Tanda Tangan')
                        ->dotSize(1.0)
                        ->lineMinWidth(0.5)
                        ->lineMaxWidth(2.5)
                        ->throttle(16)
                        ->minDistance(5)
                        ->velocityFilterWeight(0.7)
                        ->exportBackgroundColor('rgba(0,0,0,0)')
                        ->exportPenColor('#000000')
                        ->columnSpan(1),
                    Placeholder::make('signature_preview')
                        ->label('Preview Tanda Tangan Saat Ini')
                        ->content(function () {
                            $dosen = Auth::user()->dosen;
                            if ($dosen && $dosen->signature_path) {
                                $url = Storage::disk('public')->url($dosen->signature_path);
                                return new HtmlString('<div class="w-64 h-28 border border-gray-300 rounded-md flex items-center justify-center bg-gray-50 p-2"><img src="' . $url . '" class="w-full h-full object-contain" alt="Tanda Tangan Saat Ini"></div>');
                            }
                            return new HtmlString('<span class="text-sm text-gray-500">Belum ada tanda tangan.</span>');
                        })
                        ->columnSpan(1),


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
            $updateData = [
                'phone' => $data['phone'] ?? $dosen->phone,
                'skills' => $data['skills'] ?? $dosen->skills,
            ];

            if (!empty($data['signature_data'])) {
                $base64Image = $data['signature_data'];
                if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
                    $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);
                    $type = strtolower($type[1]); // png, jpg, jpeg, gif

                    if (in_array($type, ['png', 'jpg', 'jpeg', 'gif', 'svg'])) {
                        $base64Image = str_replace(' ', '+', $base64Image);
                        $imageData = base64_decode($base64Image);

                        if ($imageData !== false) {
                            $fileName = 'signature_' . time() . '.' . $type;
                            $filePath = 'dosen/signature/' . $fileName;

                            if ($dosen->signature_path) {
                                Storage::disk('public')->delete($dosen->signature_path);
                            }

                            Storage::disk('public')->put($filePath, $imageData);
                            $updateData['signature_path'] = $filePath;
                        }
                    }
                }
            }

            $dosen->update($updateData);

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
