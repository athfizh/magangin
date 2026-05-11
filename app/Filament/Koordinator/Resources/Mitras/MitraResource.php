<?php

namespace App\Filament\Koordinator\Resources\Mitras;

use App\Filament\Koordinator\Resources\Mitras\Pages\CreateMitra;
use App\Filament\Koordinator\Resources\Mitras\Pages\EditMitra;
use App\Filament\Koordinator\Resources\Mitras\Pages\ListMitras;
use App\Filament\Koordinator\Resources\Mitras\Schemas\MitraForm;
use App\Filament\Koordinator\Resources\Mitras\Tables\MitrasTable;
use App\Models\Mitra;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use App\Filament\Koordinator\Resources\Mitras\Pages\ViewMitra;
class MitraResource extends Resource
{
    protected static ?string $model = Mitra::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Master Mitra';

    public static function getNavigationLabel(): string
    {
        return 'Mitra';
    }

    public static function getModelLabel(): string
    {
        return 'Mitra';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Mitra';
    }

    public static function form(Schema $schema): Schema
    {
        return MitraForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MitraForm::infolist($schema);
    }

    public static function table(Table $table): Table
    {
        return MitrasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMitras::route('/'),
            'create' => CreateMitra::route('/create'),
            'view' => ViewMitra::route('/{record}'),
            'edit' => EditMitra::route('/{record}/edit'),
        ];
    }
}
