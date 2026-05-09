<?php

namespace App\Filament\Koordinator\Resources\Mentors\Schemas;

use App\Models\Mentor;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class MentorInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Mentor')
                    ->description('Detail nama mentor dan mitra yang terkait.')
                    ->icon('heroicon-o-user')
                    ->schema([
                        TextEntry::make('mitra.name')
                            ->label('Mitra Perusahaan')
                            ->columnSpan(1),

                        TextEntry::make('full_name')
                            ->label('Nama Lengkap')
                            ->columnSpan(1),
                        ImageEntry::make('signature_path')
                            ->label('Pratinjau Tanda Tangan')
                            ->disk('public')
                            ->height(100)
                            ->defaultImageUrl(fn($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->full_name ?? 'U') . '&color=2563eb&background=EFF6FF')
                            ->columnSpanFull(),
                    ])->columnSpanFull(),
            ]);
    }
}
