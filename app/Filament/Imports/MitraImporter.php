<?php

namespace App\Filament\Imports;

use App\Models\Mitra;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class MitraImporter extends Importer
{
    protected static ?string $model = Mitra::class;

    /**
     * Define the CSV columns that can be imported into mitra records.
     *
     * @return array<int, ImportColumn>
     */
    public static function getColumns(): array
    {
        return [
            ImportColumn::make('name')
                ->label('Nama Perusahaan')
                ->exampleHeader('name')
                ->example('PT Teknologi Nusantara')
                ->requiredMapping()
                ->rules(['required', 'string', 'max:255'])
                ->guess(['name', 'nama', 'nama perusahaan', 'perusahaan']),
            ImportColumn::make('address')
                ->label('Alamat')
                ->exampleHeader('address')
                ->example('Jl. Soekarno Hatta No. 9, Malang, Jawa Timur')
                ->ignoreBlankState()
                ->rules(['nullable', 'string'])
                ->guess(['address', 'alamat', 'lokasi']),
            ImportColumn::make('industry_type')
                ->label('Jenis Industri')
                ->exampleHeader('industry_type')
                ->example('Teknologi Informasi')
                ->ignoreBlankState()
                ->rules(['nullable', 'string', 'max:255'])
                ->guess(['industry_type', 'jenis industri', 'industri', 'industry']),
            ImportColumn::make('logo')
                ->label('Path Logo')
                ->exampleHeader('logo')
                ->example('logos/mitra/pt-teknologi-nusantara.png')
                ->ignoreBlankState()
                ->rules(['nullable', 'string', 'max:255'])
                ->guess(['logo', 'logo path', 'path logo']),
        ];
    }

    /**
     * Resolve rows by name so repeated imports update the same mitra record.
     *
     * @return Mitra
     */
    public function resolveRecord(): Mitra
    {
        return Mitra::withTrashed()->firstOrNew([
            'name' => $this->data['name'],
        ]);
    }

    /**
     * Build the completion notification for the import batch.
     *
     * @param  Import  $import
     * @return string
     */
    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Import data mitra selesai. ' . Number::format($import->successful_rows) . ' baris berhasil diproses.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' baris gagal diimpor.';
        }

        return $body;
    }

    /**
     * Normalize imported values before Filament validates each row.
     */
    protected function beforeValidate(): void
    {
        foreach (['name', 'address', 'industry_type', 'logo'] as $field) {
            if (blank($this->data[$field] ?? null)) {
                $this->data[$field] = null;
                continue;
            }

            $this->data[$field] = trim((string) $this->data[$field]);
        }
    }

    /**
     * Restore soft-deleted mitra records only after validation has passed.
     */
    protected function beforeSave(): void
    {
        if ($this->record->trashed()) {
            $this->record->restore();
        }
    }
}
