<?php

namespace App\Filament\Koordinator\Resources\Mitras\Tables;

use App\Filament\Imports\MitraImporter;
use App\Filament\Koordinator\Resources\Mitras\MitraResource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ImportAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
use Filament\Actions\Action;

class MitrasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')
                    ->label('Logo')
                    ->disk('public')
                    ->circular()
                    ->defaultImageUrl(fn($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->name ?? 'U') . '&color=2563eb&background=EFF6FF'),
                TextColumn::make('name')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('industry_type')
                    ->searchable(),
                TextColumn::make('address')
                    ->searchable(),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Action::make('create')
                    ->label('Tambah Mitra')
                    ->icon('heroicon-o-plus')
                    ->color('primary')
                    ->url(MitraResource::getUrl('create')),
                ImportAction::make('importMitras')
                    ->label('Import CSV')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->importer(MitraImporter::class)
                    ->registerModalActions([
                        Action::make('downloadExample')
                            ->label('Download example CSV file')
                            ->link()
                            ->url(asset('docs/CSV%20Mitra%20Template.csv'), shouldOpenInNewTab: true)
                            ->extraAttributes([
                                'download' => 'CSV Mitra Template.csv',
                            ]),
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),

            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
