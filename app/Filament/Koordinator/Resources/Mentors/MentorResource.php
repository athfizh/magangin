<?php

namespace App\Filament\Koordinator\Resources\Mentors;

use App\Filament\Koordinator\Resources\Mentors\Pages\CreateMentor;
use App\Filament\Koordinator\Resources\Mentors\Pages\EditMentor;
use App\Filament\Koordinator\Resources\Mentors\Pages\ListMentors;
use App\Filament\Koordinator\Resources\Mentors\Pages\ViewMentor;
use App\Filament\Koordinator\Resources\Mentors\Schemas\MentorForm;
use App\Filament\Koordinator\Resources\Mentors\Schemas\MentorInfolist;
use App\Filament\Koordinator\Resources\Mentors\Tables\MentorsTable;
use App\Models\Mentor;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MentorResource extends Resource
{
    protected static ?string $model = Mentor::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = "Master Mitra";

    public static function getNavigationLabel(): string
    {
        return 'Mentor';
    }

    public static function getModelLabel(): string
    {
        return 'Mentor';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Mentor';
    }


    public static function form(Schema $schema): Schema
    {
        return MentorForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MentorInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MentorsTable::configure($table);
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
            'index' => ListMentors::route('/'),
            'create' => CreateMentor::route('/create'),
            'view' => ViewMentor::route('/{record}'),
            'edit' => EditMentor::route('/{record}/edit'),
        ];
    }
}
