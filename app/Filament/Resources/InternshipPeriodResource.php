<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InternshipPeriodResource\Pages;
use App\Models\InternshipPeriod;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\Action;




class InternshipPeriodResource extends Resource
{
    protected static ?string $model = InternshipPeriod::class;

    public static function getNavigationIcon(): string|\BackedEnum|null
    {
        return 'heroicon-o-calendar';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Data Master Magang';
    }

    public static function getModelLabel(): string
    {
        return 'Periode Magang';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Periode Magang';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Periode')
                    ->description('Kelola data periode magang.')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Periode')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->placeholder('Contoh: Genap 2025/2026')
                            ->columnSpanFull(),

                        Forms\Components\DatePicker::make('start_date')
                            ->label('Tanggal Mulai')
                            ->required()->native(false)->displayFormat('d M Y')->placeholder('Pilih Tanggal'),

                        Forms\Components\DatePicker::make('end_date')
                            ->label('Tanggal Selesai')
                            ->required()
                            ->afterOrEqual('start_date')->native(false)->displayFormat('d M Y')->placeholder('Pilih Tanggal'),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->helperText('Jika diaktifkan, otomatis akan menonaktifkan periode lain yang sedang aktif.')
                            ->default(false)
                            ->columnSpanFull(),
                    ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Periode')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('start_date')
                    ->label('Tanggal Mulai')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('end_date')
                    ->label('Tanggal Selesai')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Status Aktif')
                    ->sortable(),
            ])
            ->defaultSort('start_date', 'desc')
            ->filters([
                //
            ])->headerActions([
                    Action::make('create')
                        ->label('Tambah Data')
                        ->icon('heroicon-o-plus')
                        ->color('primary')
                        ->url(route('filament.admin.resources.internship-periods.create')),
                ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListInternshipPeriods::route('/'),
            'create' => Pages\CreateInternshipPeriod::route('/create'),
            'edit' => Pages\EditInternshipPeriod::route('/{record}/edit'),
        ];
    }
}
