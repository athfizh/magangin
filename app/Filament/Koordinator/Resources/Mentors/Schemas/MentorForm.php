<?php

namespace App\Filament\Koordinator\Resources\Mentors\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Placeholder;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Storage;
use Saade\FilamentAutograph\Forms\Components\SignaturePad;

class MentorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Mentor')
                    ->description('Pilih Mitra perusahaan dan masukkan nama lengkap Mentor.')
                    ->icon('heroicon-o-user')
                    ->schema([
                        Select::make('mitra_id')
                            ->label('Mitra Perusahaan')
                            ->relationship('mitra', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('full_name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ])
                    ->columns(1)
                    ->columnSpanFull(),

                Section::make('Tanda Tangan')
                    ->description('Tanda tangan digital mentor.')
                    ->icon('heroicon-o-pencil-square')
                    ->schema([
                        SignaturePad::make('signature_data')
                            ->label('Buat/Perbarui Tanda Tangan')
                            ->dotSize(1.0)
                            ->lineMinWidth(0.5)
                            ->lineMaxWidth(2.5)
                            ->throttle(16)
                            ->minDistance(5)
                            ->velocityFilterWeight(0.7)
                            ->exportBackgroundColor('rgba(0,0,0,0)')
                            ->exportPenColor('#000000')
                            ->columnSpan(1),

                        TextEntry::make('signature_preview')
                            ->label('Preview Tanda Tangan Saat Ini')
                            ->state(function ($record) {
                                if ($record && $record->signature_path) {
                                    $url = Storage::disk('public')->url($record->signature_path);
                                    return new HtmlString('<div class="w-64 h-28 border border-gray-300 rounded-md flex items-center justify-center bg-gray-50 p-2"><img src="' . $url . '" class="w-full h-full object-contain" alt="Tanda Tangan Saat Ini"></div>');
                                }
                                return new HtmlString('<span class="text-sm text-gray-500">Belum ada tanda tangan.</span>');
                            })
                            ->columnSpan(1),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
