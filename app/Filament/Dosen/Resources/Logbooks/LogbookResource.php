<?php

namespace App\Filament\Dosen\Resources\Logbooks;

use App\Filament\Dosen\Resources\Logbooks\Pages\ListLogbooks;
use App\Filament\Dosen\Resources\Logbooks\Pages\ViewLogbook;
use App\Filament\Dosen\Resources\Logbooks\Pages\EditLogbook;
use App\Filament\Dosen\Resources\Logbooks\Schemas\LogbookForm;
use App\Filament\Dosen\Resources\Logbooks\Tables\LogbooksTable;
use App\Models\Dosen;
use App\Models\Logbook;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class LogbookResource extends Resource
{
    protected static ?string $model = Logbook::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Logbook Mahasiswa';

    protected static ?int $navigationSort = 2;

    protected static string|UnitEnum|null $navigationGroup = 'Master Data';

    public static function getEloquentQuery(): Builder
    {
        $user  = auth()->user();
        $dosen = Dosen::where('user_id', $user->id)->first();

        $query = parent::getEloquentQuery()
            ->where('status', '!=', 'draft');

        if ($dosen) {
            $query->whereHas('application', fn(Builder $q) =>
                $q->where('lecturer_id', $dosen->id)
            );
        } else {
            $query->whereRaw('1 = 0');
        }

        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return LogbookForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LogbooksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ActivitiesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLogbooks::route('/'),
            'view'  => ViewLogbook::route('/{record}'),
            'edit'  => EditLogbook::route('/{record}/edit'),
        ];
    }
}
