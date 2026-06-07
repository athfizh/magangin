<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VacancyResource\Pages;
use App\Models\Vacancy;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class VacancyResource extends Resource
{
    protected static ?string $model = Vacancy::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Data Master';

    protected static ?int $navigationSort = 3;

    public static function getNavigationIcon(): string|\BackedEnum|null
    {
        return 'heroicon-o-briefcase';
    }


    public static function getNavigationGroup(): ?string
    {
        return 'Data Master Magang';
    }

    public static function getNavigationLabel(): string
    {
        return 'Lowongan';
    }

    public static function getModelLabel(): string
    {
        return 'Lowongan Magang';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Lowongan';
    }

    // Hanya untuk baca dan hapus, tidak bisa buat baru
    public static function canCreate(): bool
    {
        return false;
    }

    // Hanya untuk baca dan hapus, tidak bisa edit
    public static function canEdit(\Illuminate\Database\Eloquent\Model|null $record = null): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                // ═══════════════════════════════════════
                // 1. INFORMASI PERUSAHAAN
                // ═══════════════════════════════════════
                Section::make('Informasi Perusahaan & Status')
                    ->description('Detail nama perusahaan tempat magang dilaksanakan dan status lowongan.')
                    ->icon('heroicon-o-building-office-2')
                    ->schema([
                        Forms\Components\Placeholder::make('coordinator_name')
                            ->label('Pembuat (Koordinator)')
                            ->content(fn($record) => $record && $record->coordinator ? $record->coordinator->username : 'Tidak diketahui')
                            ->columnSpanFull(),

                        Forms\Components\Placeholder::make('active_period')
                            ->label('Periode Magang')
                            ->content(fn($record) => $record && $record->internshipPeriod ? $record->internshipPeriod->name : (\App\Models\InternshipPeriod::where('is_active', true)->value('name') ?? 'Belum ada periode aktif'))
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('company_name')
                            ->label('Nama Perusahaan')
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('location')
                            ->label('Lokasi')
                            ->columnSpan(1),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->inline(false)
                            ->columnSpan(1),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // ═══════════════════════════════════════
                // 2. DETAIL LOWONGAN
                // ═══════════════════════════════════════
                Section::make('Detail Keahlian & Waktu')
                    ->description('Tentukan posisi yang dibuka, kuota peserta, dan batas waktu pendaftaran.')
                    ->icon('heroicon-o-briefcase')
                    ->schema([
                        Forms\Components\Placeholder::make('position_view')
                            ->label('Posisi yang Dibutuhkan')
                            ->content(function ($record) {
                                if (!$record || !is_array($record->position))
                                    return '-';
                                $names = [];
                                foreach ($record->position as $pos) {
                                    if (is_array($pos) && isset($pos['name'])) {
                                        $names[] = $pos['name'];
                                    } elseif (is_string($pos)) {
                                        $names[] = $pos;
                                    }
                                }
                                return empty($names) ? '-' : implode(', ', $names);
                            })
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('quota')
                            ->label('Kuota Penerimaan'),

                        Forms\Components\DatePicker::make('end_date')
                            ->label('Batas Pendaftaran')
                            ->displayFormat('d M Y'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // ═══════════════════════════════════════
                // 3. DESKRIPSI LOWONGAN
                // ═══════════════════════════════════════
                Section::make('Deskripsi Pekerjaan / Persyaratan')
                    ->description('Penjelasan rinci mengenai tugas dan persyaratan kandidat.')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        Forms\Components\RichEditor::make('description')
                            ->label('Deskripsi Lengkap')
                            ->columnSpanFull(),
                    ])
                    ->columns(1)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('coordinator.dosen.full_name')
                    ->label('Koordinator')
                    ->searchable()
                    ->sortable()
                    ->placeholder('-')
                    ->formatStateUsing(fn($state, $record): string => $state ?? $record->coordinator?->username ?? '-')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('mitra.name')
                    ->label('Perusahaan')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('mitra.address')
                    ->label('Lokasi')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TagsColumn::make('position')
                    ->label('Posisi (Tags)')
                    ->getStateUsing(function ($record) {
                        if (!is_array($record->position))
                            return [];
                        $names = [];
                        foreach ($record->position as $pos) {
                            if (is_array($pos) && isset($pos['name'])) {
                                $names[] = $pos['name'];
                            } elseif (is_string($pos)) {
                                $names[] = $pos;
                            }
                        }
                        return $names;
                    })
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
            ->actions([
                ViewAction::make(),
                DeleteAction::make()
                    ->modalHeading('Hapus Lowongan Magang')
                    ->modalDescription(fn($record) => "Apakah Anda yakin ingin menghapus data lowongan perusahaan {$record->company_name}? Tindakan ini tidak dapat dibatalkan.")
                    ->modalSubmitActionLabel('Ya, Hapus')
                    ->modalCancelActionLabel('Batal')
                    ->successNotification(
                        fn($record) => \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Data Lowongan Berhasil Dihapus')
                            ->body(new \Illuminate\Support\HtmlString(
                                '<div style="line-height:1.7">'
                                . 'Perusahaan: <strong>' . e($record->company_name) . '</strong><br>'
                                . 'Koordinator: <strong>' . e($record->coordinator?->username ?? '-') . '</strong>'
                                . '</div>'
                            ))
                    ),
            ])->actionsColumnLabel("Aksi")
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Hapus yang dipilih')
                        ->modalHeading('Hapus Lowongan Magang')
                        ->modalDescription('Apakah Anda yakin ingin menghapus data lowongan yang dipilih?')
                        ->modalSubmitActionLabel('Ya, Hapus')
                        ->modalCancelActionLabel('Batal'),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVacancies::route('/'),
            'view' => Pages\ViewVacancy::route('/{record}'),
        ];
    }
}
