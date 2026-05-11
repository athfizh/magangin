<?php

namespace App\Filament\Koordinator\Resources\Dosens;

use App\Filament\Koordinator\Resources\Dosens\Pages\CreateDosen;
use App\Filament\Koordinator\Resources\Dosens\Pages\EditDosen;
use App\Filament\Koordinator\Resources\Dosens\Pages\ListDosens;
use App\Filament\Koordinator\Resources\Dosens\Pages\ViewDosen;
use App\Filament\Koordinator\Resources\Dosens\Schemas\DosenForm;
use App\Filament\Koordinator\Resources\Dosens\Schemas\DosenInfolist;
use App\Filament\Koordinator\Resources\Dosens\Tables\DosensTable;
use App\Models\Dosen;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DosenResource extends Resource
{
    protected static ?string $model = Dosen::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Master Internal';

    protected static ?string $recordTitleAttribute = 'full_name';

    public static function form(Schema $schema): Schema
    {
        return DosenForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return DosenInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DosensTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Koordinator\Resources\Dosens\RelationManagers\ApplicationsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDosens::route('/'),
            'create' => CreateDosen::route('/create'),
            'view' => ViewDosen::route('/{record}'),
            'edit' => EditDosen::route('/{record}/edit'),
        ];
    }
}
