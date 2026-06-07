<?php

namespace App\Filament\Koordinator\Resources\InternshipApplications;

use App\Filament\Koordinator\Resources\InternshipApplications\Pages\CreateInternshipApplication;
use App\Filament\Koordinator\Resources\InternshipApplications\Pages\EditInternshipApplication;
use App\Filament\Koordinator\Resources\InternshipApplications\Pages\ListInternshipApplications;
use App\Filament\Koordinator\Resources\InternshipApplications\Pages\ViewInternshipApplication;
use App\Filament\Koordinator\Resources\InternshipApplications\Schemas\InternshipApplicationForm;
use App\Filament\Koordinator\Resources\InternshipApplications\Schemas\InternshipApplicationInfolist;
use App\Filament\Koordinator\Resources\InternshipApplications\Tables\InternshipApplicationsTable;
use App\Models\InternshipApplication;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use UnitEnum;


class InternshipApplicationResource extends Resource
{
    protected static ?string $model = InternshipApplication::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-check';

    protected static string|UnitEnum|null $navigationGroup = 'Master Magang';

    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return 'Seleksi Magang';
    }

    public static function getModelLabel(): string
    {
        return 'Seleksi Magang';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Seleksi Magang';
    }

    public static function getNavigationBadge(): ?string
    {
        $count = static::getEloquentQuery()
            ->where('status', 'pending')
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return InternshipApplicationForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return InternshipApplicationInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InternshipApplicationsTable::configure($table);
    }

    /**
     * Batasi seleksi magang sesuai program studi koordinator yang sedang login.
     *
     * @return Builder<InternshipApplication>
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->forStudentProgramStudi(Auth::user()?->dosen?->program_studi);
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
            'index' => ListInternshipApplications::route('/'),
            'create' => CreateInternshipApplication::route('/create'),
            'view' => ViewInternshipApplication::route('/{record}'),
            'edit' => EditInternshipApplication::route('/{record}/edit'),
        ];
    }
}
