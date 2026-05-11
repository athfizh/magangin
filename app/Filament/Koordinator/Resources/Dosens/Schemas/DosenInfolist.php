<?php

namespace App\Filament\Koordinator\Resources\Dosens\Schemas;

use Filament\Schemas\Schema;

class DosenInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Informasi Dosen')
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('full_name')
                            ->label('Nama Dosen'),
                        \Filament\Infolists\Components\TextEntry::make('nip')
                            ->label('NIP'),
                        \Filament\Infolists\Components\TextEntry::make('quota')
                            ->label('Sisa Kuota')
                            ->badge()
                            ->color(fn ($state) => $state > 0 ? 'success' : 'danger'),
                    ])
                    ->columns(3)->columnSpanFull(),
            ]);
    }
}
