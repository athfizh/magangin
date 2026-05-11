<?php

namespace App\Filament\Koordinator\Resources\Vacancies;

use App\Filament\Koordinator\Resources\Vacancies\Pages\CreateVacancy;
use App\Filament\Koordinator\Resources\Vacancies\Pages\EditVacancy;
use App\Filament\Koordinator\Resources\Vacancies\Pages\ListVacancies;
use App\Filament\Koordinator\Resources\Vacancies\Pages\ViewVacancy;
use App\Filament\Koordinator\Resources\Vacancies\Schemas\VacancyForm;
use App\Filament\Koordinator\Resources\Vacancies\Schemas\VacancyInfolist;
use App\Filament\Koordinator\Resources\Vacancies\Tables\VacanciesTable;
use App\Models\Vacancy;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class VacancyResource extends Resource
{
    protected static ?string $model = Vacancy::class;

    protected static string|UnitEnum|null $navigationGroup = 'Master Magang';
    protected static ?int $navigationSort = 2;

    public static function getNavigationIcon(): string|BackedEnum|null
    {
        return 'heroicon-o-briefcase';
    }

    public static function getNavigationLabel(): string
    {
        return 'Lowongan Magang';
    }

    public static function getModelLabel(): string
    {
        return 'Lowongan Magang';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Lowongan Magang';
    }

    public static function form(Schema $schema): Schema
    {
        return VacancyForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return VacancyInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VacanciesTable::configure($table);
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
            'index' => ListVacancies::route('/'),
            'create' => CreateVacancy::route('/create'),
            'view' => ViewVacancy::route('/{record}'),
            'edit' => EditVacancy::route('/{record}/edit'),
        ];
    }
}
