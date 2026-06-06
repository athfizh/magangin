<?php

namespace App\Filament\Mentor\Pages;

use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Placeholder;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Saade\FilamentAutograph\Forms\Components\SignaturePad;
use BackedEnum;

class EditProfile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationLabel = 'Profil';
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user';
    protected string $view = 'filament.mentor.pages.edit-profile';

    public ?array $data = [];

    /**
     * Isi form dengan data mentor yang sedang login.
     */
    public function mount(): void
    {
        $mentor = Auth::user()->mentor;

        if ($mentor) {
            $this->form->fill([
                'full_name'      => $mentor->full_name,
                'mitra_name'     => $mentor->mitra?->name ?? '—',
                'username'       => $mentor->user?->username ?? '—',
                'signature_data' => $mentor->signature_path
                    ? Storage::disk('public')->url($mentor->signature_path)
                    : null,
            ]);
        }
    }

    /**
     * Definisi form edit profil mentor.
     */
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Mentor')
                    ->description('Informasi profil Anda sebagai mentor.')
                    ->icon('heroicon-o-identification')
                    ->columns(2)
                    ->schema([
                        TextInput::make('full_name')
                            ->label('Nama Lengkap')
                            ->disabled(),

                        TextInput::make('mitra_name')
                            ->label('Mitra / Perusahaan')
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
                                $mentor = Auth::user()->mentor;
                                if ($mentor && $mentor->signature_path) {
                                    $url = Storage::disk('public')->url($mentor->signature_path);
                                    return new HtmlString('<div class="w-64 h-28 border border-gray-300 rounded-md flex items-center justify-center bg-gray-50 p-2"><img src="' . $url . '" class="w-full h-full object-contain" alt="Tanda Tangan Saat Ini"></div>');
                                }
                                return new HtmlString('<span class="text-sm text-gray-500">Belum ada tanda tangan.</span>');
                            })
                            ->columnSpan(1),
                    ]),

                Section::make('Keamanan Akun')
                    ->icon('heroicon-o-lock-closed')
                    ->columns(2)
                    ->schema([
                        TextInput::make('username')
                            ->label('Username')
                            ->disabled(),

                        TextInput::make('password')
                            ->label('Password Baru')
                            ->password()
                            ->revealable(),
                    ]),
            ])
            ->statePath('data');
    }

    /**
     * Simpan perubahan profil mentor (tanda tangan & password).
     */
    public function save(): void
    {
        $data   = $this->form->getState();
        $mentor = Auth::user()->mentor;

        if (!$mentor) {
            return;
        }

        $updateData = [];

        // Proses tanda tangan baru
        if (!empty($data['signature_data'])) {
            $base64Image = $data['signature_data'];
            if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
                $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);
                $type        = strtolower($type[1]);

                if (in_array($type, ['png', 'jpg', 'jpeg', 'gif', 'svg'])) {
                    $base64Image = str_replace(' ', '+', $base64Image);
                    $imageData   = base64_decode($base64Image);

                    if ($imageData !== false) {
                        $fileName = 'signature_' . time() . '.' . $type;
                        $filePath = 'mentors/signatures/' . $fileName;

                        if ($mentor->signature_path) {
                            Storage::disk('public')->delete($mentor->signature_path);
                        }

                        Storage::disk('public')->put($filePath, $imageData);
                        $updateData['signature_path'] = $filePath;
                    }
                }
            }
        }

        if (!empty($updateData)) {
            $mentor->update($updateData);
        }

        // Update password jika diisi
        $user = $mentor->user;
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
