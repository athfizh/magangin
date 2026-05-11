<?php

namespace App\Filament\Resources\Logbooks;

use App\Filament\Resources\Logbooks\Pages\ManageLogbooks;
use App\Models\Logbook;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

use Filament\Schemas\Components\DatePicker;
use Filament\Schemas\Components\Repeater;
use Filament\Schemas\Components\Select;
use Filament\Schemas\Components\Textarea;
use Filament\Schemas\Components\TimePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Illuminate\Database\Eloquent\Builder;

class LogbookResource extends Resource
{
    protected static ?string $model = Logbook::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-book-open';
    
    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Magang';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('application_id')
                    ->relationship(
                        name: 'application',
                        titleAttribute: 'id',
                        modifyQueryUsing: fn (Builder $query) => $query->with('student.studentProfile')
                    )
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->student?->studentProfile?->full_name ?? $record->student?->username ?? 'Unknown')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('Aplikasi Magang (Mahasiswa)'),
                
                DatePicker::make('start_date')
                    ->required()
                    ->label('Tanggal Mulai'),

                DatePicker::make('end_date')
                    ->required()
                    ->label('Tanggal Selesai'),

                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'submitted' => 'Menunggu Persetujuan',
                        'revision' => 'Revisi',
                        'approved_by_dosen' => 'Disetujui Dosen',
                        'approved_by_mentor' => 'Disetujui Mentor',
                    ])
                    ->required()
                    ->label('Status'),

                Textarea::make('rejection_notes')
                    ->label('Catatan Revisi / Penolakan')
                    ->columnSpanFull(),

                Repeater::make('activities')
                    ->relationship('activities')
                    ->label('Aktivitas')
                    ->columns(3)
                    ->columnSpanFull()
                    ->components([
                        DatePicker::make('date')
                            ->required()
                            ->label('Tanggal'),
                        TimePicker::make('start_time')
                            ->required()
                            ->label('Waktu Mulai'),
                        TimePicker::make('end_time')
                            ->required()
                            ->label('Waktu Selesai'),
                        Textarea::make('activity')
                            ->required()
                            ->label('Deskripsi Aktivitas')
                            ->columnSpanFull(),
                    ])
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('application.student.studentProfile.full_name')
                    ->label('Mahasiswa')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('application.vacancy.mitra.name')
                    ->label('Mitra / Perusahaan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('start_date')
                    ->date()
                    ->label('Mulai')
                    ->sortable(),

                TextColumn::make('end_date')
                    ->date()
                    ->label('Selesai')
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'submitted' => 'warning',
                        'revision' => 'danger',
                        'approved_by_dosen' => 'success',
                        'approved_by_mentor' => 'success',
                        default => 'primary',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'draft' => 'Draft',
                        'submitted' => 'Menunggu',
                        'revision' => 'Revisi',
                        'approved_by_dosen' => 'Disetujui Dosen',
                        'approved_by_mentor' => 'Disetujui Mentor',
                        default => $state,
                    })
                    ->label('Status'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageLogbooks::route('/'),
        ];
    }
}
