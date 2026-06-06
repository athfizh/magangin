<?php

namespace App\Filament\Imports;

use App\Models\InternshipPeriod;
use App\Models\Mitra;
use App\Models\Vacancy;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;
use Illuminate\Validation\ValidationException;

class VacancyImporter extends Importer
{
    protected static ?string $model = Vacancy::class;

    /**
     * Define the CSV columns that can be imported into vacancy records.
     *
     * @return array<int, ImportColumn>
     */
    public static function getColumns(): array
    {
        return [
            ImportColumn::make('mitra_name')
                ->label('Nama Mitra')
                ->exampleHeader('mitra_name')
                ->example('PT Teknologi Nusantara')
                ->requiredMapping()
                ->rules(['required', 'string', 'max:255'])
                ->fillRecordUsing(fn (): null => null)
                ->guess(['mitra_name', 'mitra', 'nama mitra', 'perusahaan', 'company']),
            ImportColumn::make('position')
                ->label('Posisi')
                ->exampleHeader('position')
                ->example('Backend Developer,Frontend Developer')
                ->array(',')
                ->requiredMapping()
                ->rules(['required', 'array', 'min:1'])
                ->nestedRecursiveRules(['string', 'max:255'])
                ->guess(['position', 'posisi', 'posisi magang', 'jabatan']),
            ImportColumn::make('description')
                ->label('Deskripsi')
                ->exampleHeader('description')
                ->example('Membantu pengembangan aplikasi internal perusahaan.')
                ->requiredMapping()
                ->rules(['required', 'string'])
                ->guess(['description', 'deskripsi', 'deskripsi pekerjaan']),
            ImportColumn::make('quota')
                ->label('Kuota')
                ->exampleHeader('quota')
                ->example('3')
                ->integer()
                ->requiredMapping()
                ->rules(['required', 'integer', 'min:1', 'max:100'])
                ->guess(['quota', 'kuota']),
            ImportColumn::make('end_date')
                ->label('Batas Pendaftaran')
                ->exampleHeader('end_date')
                ->example('2026-08-31')
                ->requiredMapping()
                ->rules(['required', 'date'])
                ->guess(['end_date', 'batas pendaftaran', 'deadline']),
            ImportColumn::make('is_active')
                ->label('Status Aktif')
                ->exampleHeader('is_active')
                ->example('1')
                ->boolean()
                ->ignoreBlankState()
                ->rules(['nullable', 'boolean'])
                ->guess(['is_active', 'aktif', 'status']),
        ];
    }

    /**
     * Always create a new vacancy row for every imported CSV row.
     *
     * @return Vacancy
     */
    public function resolveRecord(): Vacancy
    {
        return new Vacancy();
    }

    /**
     * Build the completion notification for the import batch.
     *
     * @param  Import  $import
     * @return string
     */
    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Import data lowongan magang selesai. ' . Number::format($import->successful_rows) . ' baris berhasil diproses.';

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
        foreach (['mitra_name', 'description', 'end_date'] as $field) {
            if (isset($this->data[$field])) {
                $this->data[$field] = trim((string) $this->data[$field]);
            }
        }

        if (($this->data['is_active'] ?? null) === null) {
            $this->data['is_active'] = true;
        }

        if (array_key_exists('position', $this->data)) {
            $this->data['position'] = collect($this->data['position'] ?? [])
                ->map(fn (mixed $position): string => trim((string) $position))
                ->filter()
                ->unique()
                ->values()
                ->all();
        }
    }

    /**
     * Attach coordinator, active period, and mitra relation before filling the vacancy.
     */
    protected function beforeFill(): void
    {
        $activePeriodId = InternshipPeriod::query()
            ->where('is_active', true)
            ->value('id');

        if (! $activePeriodId) {
            $this->failRow('Belum ada periode magang aktif.');
        }

        $mitra = Mitra::query()
            ->where('name', $this->data['mitra_name'])
            ->first();

        if (! $mitra) {
            $this->failRow("Mitra dengan nama {$this->data['mitra_name']} tidak ditemukan.");
        }

        $this->record->coordinator_id = $this->import->user_id;
        $this->record->period_id = $activePeriodId;
        $this->record->mitra_id = $mitra->id;
    }

    /**
     * Mark the current CSV row as failed with a field-level validation message.
     *
     * @param  string  $message
     * @return never
     */
    protected function failRow(string $message): never
    {
        throw ValidationException::withMessages([
            'mitra_name' => $message,
        ]);
    }
}
