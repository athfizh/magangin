<?php

namespace App\Filament\Koordinator\Resources;

use App\Filament\Koordinator\Resources\VacancyResource\Pages;
use App\Models\Vacancy;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class VacancyResource extends Resource
{
    protected static ?string $model = Vacancy::class;
    protected static string|UnitEnum|null $navigationGroup = 'Master Magang';

    protected static ?int $navigationSort = 2;

    public static function getNavigationIcon(): string|\BackedEnum|null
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
        return $schema
            ->components([
                // ═══════════════════════════════════════
                // 1. INFORMASI PERUSAHAAN — full width
                // ═══════════════════════════════════════
                Section::make('Informasi Perusahaan & Status')
                    ->description('Detail nama perusahaan tempat magang dilaksanakan dan status lowongan.')
                    ->icon('heroicon-o-building-office-2')
                    ->schema([
                        Forms\Components\Hidden::make('period_id')
                            ->default(fn() => \App\Models\InternshipPeriod::where('is_active', true)->value('id')),

                        Forms\Components\Placeholder::make('active_period')
                            ->label('Periode Magang')
                            ->content(fn($record) => $record && $record->internshipPeriod ? $record->internshipPeriod->name : (\App\Models\InternshipPeriod::where('is_active', true)->value('name') ?? 'Belum ada periode aktif'))
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('company_name')
                            ->label('Nama Perusahaan')
                            ->placeholder('PT. Teknologi Maju Jaya')
                            ->required()
                            ->maxLength(255)
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('location')
                            ->label('Lokasi')
                            ->placeholder('Remote, Jakarta Selatan, dll.')
                            ->maxLength(255)
                            ->columnSpan(1),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true)
                            ->helperText('Jika aktif, lowongan dapat dilihat dan dilamar oleh mahasiswa.')
                            ->inline(false)
                            ->columnSpan(1),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // ═══════════════════════════════════════
                // 2. DETAIL LOWONGAN — full width
                // ═══════════════════════════════════════
                Section::make('Detail Keahlian & Waktu')
                    ->description('Tentukan posisi yang dibuka, kuota peserta, dan batas waktu pendaftaran.')
                    ->icon('heroicon-o-briefcase')
                    ->schema([
                        Forms\Components\TagsInput::make('position')
                            ->label('Posisi yang Dibutuhkan')
                            ->placeholder('Ketik nama posisi, lalu Enter...')
                            ->required()
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('quota')
                            ->label('Kuota Penerimaan')
                            ->placeholder('Contoh: 3')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(100),

                        Forms\Components\DatePicker::make('end_date')
                            ->label('Batas Pendaftaran')
                            ->required()
                            ->native(false)
                            ->displayFormat('d M Y')
                            ->placeholder('Pilih tanggal'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // ═══════════════════════════════════════
                // 3. DESKRIPSI LOWONGAN — full width
                // ═══════════════════════════════════════
                Section::make('Deskripsi Pekerjaan / Persyaratan')
                    ->description('Penjelasan rinci mengenai tugas dan persyaratan kandidat.')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        Forms\Components\RichEditor::make('description')
                            ->label('Deskripsi Lengkap')
                            ->placeholder('Tuliskan deskripsi pekerjaan, kriteria mahasiswa, dan informasi penting lainnya...')
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columns(1)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            // Default filter to only show vacancies created by the current coordinator
            ->modifyQueryUsing(fn($query) => $query->where('coordinator_id', Auth::id()))
            ->columns([
                Tables\Columns\TextColumn::make('company_name')
                    ->label('Perusahaan')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('location')
                    ->label('Lokasi')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TagsColumn::make('position')
                    ->label('Posisi (Tags)')
                    ->searchable(),

                Tables\Columns\TextColumn::make('quota')
                    ->label('Kuota')
                    ->numeric()
                    ->sortable()
                    ->alignCenter(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Status Aktif')
                    ->boolean()
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('end_date')
                    ->label('Batas Pendaftaran')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Aktif')
                    ->boolean()
                    ->trueLabel('Aktif')
                    ->falseLabel('Nonaktif')
                    ->native(false),
            ])
            ->headerActions([
                Action::make('create')
                    ->label('Tambah Lowongan')
                    ->icon('heroicon-o-plus')
                    ->color('primary')
                    ->url(fn(): string => static::getUrl('create')),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])->actionsColumnLabel("Aksi")
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVacancies::route('/'),
            'create' => Pages\CreateVacancy::route('/create'),
            'view' => Pages\ViewVacancy::route('/{record}'),
            'edit' => Pages\EditVacancy::route('/{record}/edit'),
        ];
    }
}
