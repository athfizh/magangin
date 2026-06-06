<?php

namespace App\Filament\Imports;

use App\Models\Dosen;
use App\Models\User;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Number;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class DosenImporter extends Importer
{
    protected static ?string $model = Dosen::class;

    /**
     * Define the CSV columns that can be imported into dosen records.
     *
     * @return array<int, ImportColumn>
     */
    public static function getColumns(): array
    {
        return [
            ImportColumn::make('nip')
                ->label('NIP')
                ->exampleHeader('nip')
                ->example('198801012020121001')
                ->requiredMapping()
                ->rules(['required', 'string', 'max:50'])
                ->guess(['nip', 'username']),
            ImportColumn::make('full_name')
                ->label('Nama Lengkap')
                ->exampleHeader('full_name')
                ->example('Dr. Budi Santoso, S.Kom., M.Kom.')
                ->requiredMapping()
                ->rules(['required', 'string', 'max:255'])
                ->guess(['nama lengkap', 'nama', 'full name']),
            ImportColumn::make('program_studi')
                ->label('Program Studi')
                ->exampleHeader('program_studi')
                ->example('TI')
                ->requiredMapping()
                ->rules(['required', 'in:TI,SIB,PPLS'])
                ->guess(['program studi', 'prodi']),
            ImportColumn::make('phone')
                ->label('Nomor Telepon')
                ->exampleHeader('phone')
                ->example('081234567890')
                ->ignoreBlankState()
                ->rules(['nullable', 'string', 'max:20'])
                ->guess(['phone', 'telepon', 'no hp', 'nomor hp', 'whatsapp']),
            ImportColumn::make('quota')
                ->label('Kuota Bimbingan')
                ->exampleHeader('quota')
                ->example('5')
                ->integer()
                ->ignoreBlankState()
                ->rules(['nullable', 'integer', 'min:0', 'max:50'])
                ->guess(['quota', 'kuota', 'kuota bimbingan']),
            ImportColumn::make('skills')
                ->label('Skills')
                ->exampleHeader('skills')
                ->example('Laravel,Database,Data Science')
                ->array(',')
                ->ignoreBlankState()
                ->rules(['nullable', 'array'])
                ->nestedRecursiveRules(['string', 'max:100'])
                ->guess(['skills', 'skill', 'keahlian']),
            ImportColumn::make('role')
                ->label('Role Akun')
                ->exampleHeader('role')
                ->example('supervisor')
                ->ignoreBlankState()
                ->rules(['nullable', 'in:supervisor,intern_coordinator'])
                ->fillRecordUsing(fn (): null => null)
                ->guess(['role', 'role akun']),
            ImportColumn::make('is_active')
                ->label('Akun Aktif')
                ->exampleHeader('is_active')
                ->example('1')
                ->boolean()
                ->ignoreBlankState()
                ->rules(['nullable', 'boolean'])
                ->fillRecordUsing(fn (): null => null)
                ->guess(['is_active', 'aktif', 'akun aktif']),
        ];
    }

    /**
     * Resolve rows by NIP so repeated imports update the same dosen record.
     *
     * @return Dosen
     */
    public function resolveRecord(): Dosen
    {
        return Dosen::withTrashed()->firstOrNew([
            'nip' => $this->data['nip'],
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
        $body = 'Import data dosen selesai. ' . Number::format($import->successful_rows) . ' baris berhasil diproses.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' baris gagal diimpor.';
        }

        $body .= ' Akun dosen baru dibuat otomatis dengan username = NIP dan password awal = NIP.';

        return $body;
    }

    /**
     * Normalize imported values before Filament validates each row.
     */
    protected function beforeValidate(): void
    {
        foreach (['phone', 'quota', 'role', 'is_active'] as $field) {
            if (($this->data[$field] ?? null) === null) {
                $this->data[$field] = null;
            }
        }

        if (isset($this->data['program_studi'])) {
            $this->data['program_studi'] = Str::upper(trim((string) $this->data['program_studi']));
        }

        if (isset($this->data['role'])) {
            $this->data['role'] = Str::lower(trim((string) $this->data['role']));
        }

        foreach (['nip', 'full_name', 'phone'] as $field) {
            if (isset($this->data[$field])) {
                $this->data[$field] = trim((string) $this->data[$field]);
            }
        }

        if (array_key_exists('skills', $this->data)) {
            $this->data['skills'] = collect($this->data['skills'] ?? [])
                ->map(fn (mixed $skill): string => trim((string) $skill))
                ->filter()
                ->unique()
                ->values()
                ->all();
        }
    }

    /**
     * Prepare the related dosen account before the row is filled.
     */
    protected function beforeFill(): void
    {
        $this->record->user()->associate($this->resolveDosenUser());
    }

    /**
     * Restore soft-deleted dosen records only after validation has passed.
     */
    protected function beforeSave(): void
    {
        if ($this->record->trashed()) {
            $this->record->restore();
        }
    }

    /**
     * Keep the related dosen account attributes in sync after import.
     */
    protected function afterSave(): void
    {
        $user = $this->record->user;

        if (! $user) {
            return;
        }

        $updates = [];

        if ($user->username !== $this->record->nip) {
            $updates['username'] = $this->record->nip;
        }

        if (filled($this->data['role'] ?? null) && $user->role !== $this->data['role']) {
            $updates['role'] = $this->data['role'];
        }

        if (($this->data['is_active'] ?? null) !== null && $user->is_active !== (bool) $this->data['is_active']) {
            $updates['is_active'] = (bool) $this->data['is_active'];
        }

        if ($updates !== []) {
            $user->update($updates);
        }
    }

    /**
     * Find or create the account associated with the imported dosen record.
     *
     * @return User
     */
    protected function resolveDosenUser(): User
    {
        $nip = $this->data['nip'];

        if ($this->record->exists && $this->record->user) {
            $user = $this->record->user;

            if (! in_array($user->role, ['supervisor', 'intern_coordinator'], true)) {
                $this->failRow("User dengan username {$user->username} bukan akun dosen/koordinator.");
            }

            return $user;
        }

        $user = User::query()->where('username', $nip)->first();

        if ($user) {
            if (! in_array($user->role, ['supervisor', 'intern_coordinator'], true)) {
                $this->failRow("Username {$nip} sudah dipakai oleh akun non-dosen.");
            }

            $linkedDosen = Dosen::withTrashed()
                ->where('user_id', $user->id)
                ->first();

            if ($linkedDosen && (! $this->record->exists || $linkedDosen->getKey() !== $this->record->getKey())) {
                $this->failRow("Username {$nip} sudah terhubung ke data dosen lain.");
            }

            return $user;
        }

        return User::create([
            'username' => $nip,
            'password' => Hash::make($nip),
            'role' => $this->data['role'] ?: 'supervisor',
            'is_active' => ($this->data['is_active'] ?? null) === null ? true : (bool) $this->data['is_active'],
        ]);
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
            'nip' => $message,
        ]);
    }
}
