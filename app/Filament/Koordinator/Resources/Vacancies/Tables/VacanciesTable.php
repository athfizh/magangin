<?php

namespace App\Filament\Koordinator\Resources\Vacancies\Tables;

use App\Filament\Koordinator\Resources\Vacancies\VacancyResource;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TagsColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class VacanciesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn($query) => $query->where('coordinator_id', Auth::id()))
            ->columns([
                TextColumn::make('mitra.name')
                    ->label('Perusahaan')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('mitra.address')
                    ->label('Lokasi')
                    ->searchable()
                    ->sortable(),

                TagsColumn::make('position')
                    ->label('Posisi (Tags)')
                    ->searchable(),

                TextColumn::make('quota')
                    ->label('Kuota')
                    ->numeric()
                    ->sortable()
                    ->alignCenter(),

                IconColumn::make('is_active')
                    ->label('Status Aktif')
                    ->boolean()
                    ->alignCenter(),

                TextColumn::make('end_date')
                    ->label('Batas Pendaftaran')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])->headerActions([
                    Action::make('create')
                        ->label('Tambah Mitra')
                        ->icon('heroicon-o-plus')
                        ->color('primary')
                        ->url(VacancyResource::getUrl('create')),
                ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Status Aktif')
                    ->boolean()
                    ->trueLabel('Aktif')
                    ->falseLabel('Nonaktif')
                    ->native(false),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->actionsColumnLabel("Aksi")
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
