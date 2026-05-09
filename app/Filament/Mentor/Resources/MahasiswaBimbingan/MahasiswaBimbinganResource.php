<?php

namespace App\Filament\Mentor\Resources\MahasiswaBimbingan;

use App\Filament\Mentor\Resources\MahasiswaBimbingan\Pages\ListMahasiswaBimbingan;
use App\Filament\Mentor\Resources\MahasiswaBimbingan\Pages\ViewMahasiswaBimbingan;
use App\Filament\Mentor\Resources\MahasiswaBimbingan\Tables\MahasiswaBimbinganTable;
use App\Filament\Mentor\Resources\MahasiswaBimbingan\Schemas\MahasiswaBimbinganInfolist;
use App\Models\InternshipApplication;
use App\Models\Mentor;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class MahasiswaBimbinganResource extends Resource
{
    protected static ?string $model = InternshipApplication::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-academic-cap';

    protected static string|UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 1;

    /**
     * Label navigasi sidebar.
     */
    public static function getNavigationLabel(): string
    {
        return 'Mahasiswa Bimbingan';
    }

    /**
     * Label model tunggal.
     */
    public static function getModelLabel(): string
    {
        return 'Mahasiswa Bimbingan';
    }

    /**
     * Label model jamak.
     */
    public static function getPluralModelLabel(): string
    {
        return 'Mahasiswa Bimbingan';
    }

    /**
     * Filter query: hanya mahasiswa yang dibimbing mentor yang login dan sudah diterima.
     */
    public static function getEloquentQuery(): Builder
    {
        $mentor = Mentor::where('user_id', Auth::id())->first();

        $query = parent::getEloquentQuery()
            ->where('status', 'accepted');

        if ($mentor) {
            $query->where('mentor_id', $mentor->id);
        } else {
            $query->whereRaw('1 = 0');
        }

        return $query;
    }

    /**
     * Infolist untuk halaman View.
     */
    public static function infolist(Schema $schema): Schema
    {
        return MahasiswaBimbinganInfolist::configure($schema);
    }

    /**
     * Tabel list mahasiswa bimbingan.
     */
    public static function table(Table $table): Table
    {
        return MahasiswaBimbinganTable::configure($table);
    }

    /**
     * Halaman-halaman yang tersedia — hanya Index dan View.
     */
    public static function getPages(): array
    {
        return [
            'index' => ListMahasiswaBimbingan::route('/'),
            'view' => ViewMahasiswaBimbingan::route('/{record}'),
        ];
    }
}
