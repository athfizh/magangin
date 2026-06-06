<?php

namespace App\Filament\Resources;

use App\Filament\Imports\MitraImporter;
use App\Filament\Resources\MitraResource\Pages;
use App\Models\Mitra;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ImportAction;
use Filament\Actions\ViewAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

/**
 * Filament v4 Resource untuk CRUD data Mitra (Perusahaan) di Admin Panel.
 */
class MitraResource extends Resource
{
    protected static ?string $model = Mitra::class;

    /**
     * Icon navigasi sidebar.
     *
     * @return string|\BackedEnum|null
     */
    public static function getNavigationIcon(): string|\BackedEnum|null
    {
        return 'heroicon-o-building-office-2';
    }

    /**
     * Group navigasi di sidebar.
     *
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return 'DATA MASTER AKTOR';
    }

    /**
     * Label navigasi sidebar.
     *
     * @return string
     */
    public static function getNavigationLabel(): string
    {
        return 'Mitra';
    }

    /**
     * Label model singular.
     *
     * @return string
     */
    public static function getModelLabel(): string
    {
        return 'Mitra';
    }

    /**
     * Label model plural.
     *
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return 'Mitra';
    }

    /**
     * Urutan navigasi di sidebar.
     *
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 4;
    }

    /**
     * Definisi form schema untuk Create dan Edit mitra.
     *
     * @param  Schema  $schema
     * @return Schema
     */
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                // ═══════════════════════════════════════
                // 1. INFORMASI PERUSAHAAN
                // ═══════════════════════════════════════
                Section::make('Informasi Perusahaan')
                    ->description('Data identitas mitra/perusahaan yang bermitra dengan JTI.')
                    ->icon('heroicon-o-building-office-2')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Perusahaan')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->placeholder('Nama lengkap perusahaan')
                            ->columnSpanFull(),

                        Forms\Components\Select::make('address')
                            ->label('Provinsi')
                            ->options(function (): array {
                                $response = Http::get('https://wilayah.id/api/provinces.json');

                                if (! $response->successful()) {
                                    return [];
                                }

                                return collect($response->json('data'))
                                    ->pluck('name', 'name')
                                    ->all();
                            })
                            ->searchable()
                            ->preload()
                            ->required()
                            ->placeholder('Pilih provinsi')
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('industry_type')
                            ->label('Jenis Industri')
                            ->placeholder('Contoh: Teknologi Informasi, Manufaktur, dll.')
                            ->maxLength(255),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // ═══════════════════════════════════════
                // 2. LOGO
                // ═══════════════════════════════════════
                Section::make('Logo Perusahaan')
                    ->description('Upload logo perusahaan untuk ditampilkan di halaman lowongan (opsional).')
                    ->icon('heroicon-o-photo')
                    ->schema([
                        Forms\Components\Placeholder::make('logo_preview')
                            ->label('Logo Saat Ini')
                            ->content(function (?Mitra $record): HtmlString {
                                if (! $record?->logo || ! Storage::disk('public')->exists($record->logo)) {
                                    return new HtmlString('<span class="text-sm text-gray-500 dark:text-gray-400">Belum ada logo mitra.</span>');
                                }

                                $url = Storage::disk('public')->url($record->logo);
                                $name = e($record->name ?? 'Mitra');

                                return new HtmlString(
                                    '<div class="flex items-center gap-4">'
                                    . '<img src="' . e($url) . '" alt="Logo ' . $name . '" class="h-28 w-28 rounded-lg object-contain bg-white p-2 ring-1 ring-gray-200 dark:ring-gray-700">'
                                    . '</div>'
                                );
                            })
                            ->visible(fn($livewire) => $livewire instanceof Pages\EditMitra || $livewire instanceof Pages\ViewMitra)
                            ->columnSpan(1),

                        Forms\Components\FileUpload::make('logo')
                            ->label('Logo')
                            ->image()
                            ->disk('public')
                            ->directory('logos/mitra')
                            ->imagePreviewHeight('100')
                            ->maxSize(2048)
                            ->dehydrated(fn($state): bool => filled($state))
                            ->hidden(fn($livewire) => $livewire instanceof Pages\ViewMitra)
                            ->helperText('Format: JPG, PNG, WebP. Maks 2MB.')
                            ->columnSpan(fn($livewire) => $livewire instanceof Pages\CreateMitra ? 2 : 1),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }

    /**
     * Definisi tabel untuk daftar mitra.
     *
     * @param  Table  $table
     * @return Table
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->label('Logo')
                    ->disk('public')
                    ->height(36)
                    ->width(36)
                    ->defaultImageUrl(null),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Perusahaan')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('industry_type')
                    ->label('Jenis Industri')
                    ->searchable()
                    ->badge()
                    ->color('success')
                    ->placeholder('—'),

                Tables\Columns\TextColumn::make('mentors_count')
                    ->label('Jumlah Mentor')
                    ->counts('mentors')
                    ->alignCenter()
                    ->sortable(),

                Tables\Columns\TextColumn::make('address')
                    ->label('Alamat')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('industry_type')
                    ->label('Jenis Industri')
                    ->options(fn() => Mitra::whereNotNull('industry_type')
                        ->distinct()
                        ->pluck('industry_type', 'industry_type'))
                    ->searchable(),
            ])
            ->headerActions([
                Action::make('create')
                    ->label('Tambah Mitra')
                    ->icon('heroicon-o-plus')
                    ->color('primary')
                    ->url(fn() => static::getUrl('create')),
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
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->modalHeading('Hapus Mitra')
                    ->modalDescription(fn($record) => "Hapus mitra \"{$record->name}\"? Semua mentor yang terhubung ke mitra ini juga akan dihapus.")
                    ->modalSubmitActionLabel('Ya, Hapus')
                    ->modalCancelActionLabel('Batal')
                    ->successNotification(
                        fn($record) => \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Mitra Berhasil Dihapus')
                            ->body(new \Illuminate\Support\HtmlString(
                                '<strong>' . e($record->name) . '</strong> telah dihapus.'
                            ))
                    ),
            ])->actionsColumnLabel('Aksi')
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Hapus yang dipilih')
                        ->modalHeading('Hapus Mitra')
                        ->modalDescription('Hapus mitra yang dipilih? Semua mentor terkait juga akan dihapus.')
                        ->modalSubmitActionLabel('Ya, Hapus')
                        ->modalCancelActionLabel('Batal'),
                ]),
            ])
            ->defaultSort('name', 'asc');
    }

    /**
     * Relasi yang di-register untuk resource ini.
     *
     * @return array
     */
    public static function getRelations(): array
    {
        return [];
    }

    /**
     * Daftar halaman (pages) untuk resource ini.
     *
     * @return array
     */
    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListMitras::route('/'),
            'create' => Pages\CreateMitra::route('/create'),
            'view'   => Pages\ViewMitra::route('/{record}'),
            'edit'   => Pages\EditMitra::route('/{record}/edit'),
        ];
    }
}
