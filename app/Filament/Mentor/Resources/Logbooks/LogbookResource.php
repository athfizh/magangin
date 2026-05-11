<?php

namespace App\Filament\Mentor\Resources\Logbooks;

use App\Filament\Mentor\Resources\Logbooks\Pages\EditLogbook;
use App\Filament\Mentor\Resources\Logbooks\Pages\ListLogbooks;
use App\Filament\Mentor\Resources\Logbooks\Pages\ViewLogbook;
use App\Filament\Mentor\Resources\Logbooks\Schemas\LogbookForm;
use App\Filament\Mentor\Resources\Logbooks\Schemas\LogbookInfolist;
use App\Filament\Mentor\Resources\Logbooks\Tables\LogbooksTable;
use App\Filament\Mentor\Resources\Logbooks\RelationManagers\ActivitiesRelationManager;
use App\Models\Logbook;
use App\Models\Mentor;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class LogbookResource extends Resource
{
    protected static ?string $model = Logbook::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 2;

    /**
     * Filter: hanya logbook dari mahasiswa yang dibimbing mentor ini.
     * Status bukan draft.
     */
    public static function getEloquentQuery(): Builder
    {
        $mentor = Mentor::where('user_id', Auth::id())->first();

        $query = parent::getEloquentQuery()
            ->where('status', '!=', 'draft');

        if ($mentor) {
            $query->whereHas(
                'application',
                fn(Builder $q) =>
                $q->where('mentor_id', $mentor->id)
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

    public static function infolist(Schema $schema): Schema
    {
        return LogbookInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LogbooksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            ActivitiesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLogbooks::route('/'),
            'view' => ViewLogbook::route('/{record}'),
            'edit' => EditLogbook::route('/{record}/edit'),
        ];
    }
}
