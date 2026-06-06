<?php

namespace App\Filament\Koordinator\Resources\Mitras\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Http;

class MitraForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make("Informasi Mitra")
                    ->description('Informasi mengenai mitra.')
                    ->icon('heroicon-o-building-office-2')
                    ->schema([
                        \Filament\Forms\Components\Placeholder::make('logo_preview')
                            ->label('Logo Saat Ini')
                            ->content(function ($record): HtmlString {
                                if (! $record?->logo || ! Storage::disk('public')->exists($record->logo)) {
                                    return new HtmlString('<span class="text-sm text-gray-500 dark:text-gray-400">Belum ada logo mitra.</span>');
                                }

                                $url = Storage::disk('public')->url($record->logo);
                                $name = e($record->name ?? 'Mitra');

                                return new HtmlString(
                                    '<div class="flex items-center gap-4">'
                                    . '<img src="' . e($url) . '" alt="Logo ' . $name . '" class="rounded-lg object-contain bg-white p-2 ring-1 ring-gray-200 dark:ring-gray-700" style="width: 7rem; height: 7rem; object-fit: contain;">'
                                    . '</div>'
                                );
                            })
                            ->visible(fn($livewire) => $livewire instanceof \App\Filament\Koordinator\Resources\Mitras\Pages\EditMitra)
                            ->columnSpan(1),

                        FileUpload::make('logo')
                            ->label('Logo Mitra')
                            ->disk('public')
                            ->directory('mitra/logo')
                            ->maxSize(2048)
                            ->image()
                            ->imageEditor()
                            ->avatar()
                            ->dehydrated(fn($state): bool => filled($state))
                            ->helperText('Maks. 2 MB. Format JPG / PNG.')
                            ->columnSpan(fn($livewire) => $livewire instanceof \App\Filament\Koordinator\Resources\Mitras\Pages\CreateMitra ? 2 : 1),
                        TextInput::make('name')
                            ->label('Nama Mitra')
                            ->required()
                            ->columnSpan(1),
                        Select::make('industry_type')
                            ->label('Jenis Industri')
                            ->options([
                                'Software House' => 'Software House',
                                'Fintech' => 'Fintech',
                                'Edutech' => 'Edutech',
                                'Healthtech' => 'Healthtech',
                                'E-Commerce' => 'E-Commerce',
                                'Lainnya' => 'Lainnya',
                            ])
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpan(1),
                        Select::make('address')->label('Provinsi')->options(function () {
                            $response = Http::get('https://wilayah.id/api/provinces.json');

                            if ($response->successful()) {
                                $provinces = $response->json('data');

                                // Ubah menjadi collection dan gunakan 'name' sebagai value dan label
                                // Hasilnya: ['Banten' => 'Banten', 'DKI Jakarta' => 'DKI Jakarta']
                                return collect($provinces)->pluck('name', 'name');
                            }

                            // Return array kosong jika API gagal dipanggil
                            return [];
                        })
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpan(1),
                    ])->columns(2)->columnSpanFull(),

                Section::make("Data Mentor")
                    ->description('Informasi mengenai data mentor di perusahaan mitra.')
                    ->icon('heroicon-o-user-group')
                    ->schema([
                        Repeater::make('mentors')
                            ->label('Mentor')
                            ->schema([
                                Hidden::make('id'),
                                TextInput::make('full_name')
                                    ->label('Nama Mentor')
                                    ->required()
                                    ->columnSpanFull(),

                            ])
                            ->defaultItems(0)
                            ->collapsible()
                            ->itemLabel(fn($state) => $state['full_name'] ?? 'Mentor Baru')
                            ->columnSpanFull(),
                    ])->columns(2)->columnSpanFull(),
            ]);

    }

    /**
     * Infolist untuk halaman View Mitra
     */
    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Mitra')
                    ->icon('heroicon-o-building-office-2')
                    ->schema([
                        ImageEntry::make('logo')
                            ->label('Logo Mitra')
                            ->disk('public')
                            ->defaultImageUrl(fn($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->name ?? 'U') . '&color=2563eb&background=EFF6FF')
                            ->circular()
                            ->columnSpanFull(),
                        TextEntry::make('name')
                            ->label('Nama Mitra'),
                        TextEntry::make('industry_type')
                            ->label('Jenis Industri'),
                        TextEntry::make('address')
                            ->label('Lokasi/Alamat')
                            ->columnSpanFull(),
                    ])->columnSpanFull(),

                Section::make('Data Mentor')
                    ->description('Daftar mentor di perusahaan mitra ini.')
                    ->icon('heroicon-o-user-group')
                    ->schema([
                        RepeatableEntry::make('mentors')
                            ->label('')
                            ->schema([
                                TextEntry::make('full_name')
                                    ->label('Nama Mentor'),
                            ])
                            ->columnSpanFull(),
                    ])->columnSpanFull(),
            ]);
    }
}
