<?php

namespace App\Filament\Koordinator\Resources\Dosens\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class DosenForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('full_name')
                    ->label('Nama Dosen')
                    ->disabled()
                    ->columnSpanFull(),
                TextInput::make('quota')
                    ->label('Kuota Bimbingan')
                    ->numeric()
                    ->required()
                    ->minValue(0),
            ]);
    }
}
