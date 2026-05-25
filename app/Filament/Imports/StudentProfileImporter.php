<?php

namespace App\Filament\Imports;

use App\Models\StudentProfile;
use App\Models\User;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Number;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StudentProfileImporter extends Importer
{
    protected static ?string $model = StudentProfile::class;

    /**
     * Define the CSV columns that can be imported into student profiles.
     *
     * @return array<int, ImportColumn>
     */
    public static function getColumns(): array
    {
        return [
            ImportColumn::make('full_name')
                ->label('Nama Lengkap')
                ->exampleHeader('full_name')
                ->example('Budi Santoso')
                ->requiredMapping()
                ->rules(['required', 'string', 'max:255'])
                ->guess(['nama lengkap', 'nama', 'full name']),
            ImportColumn::make('nim')
                ->label('NIM')
                ->exampleHeader('nim')
                ->example('244107020001')
                ->requiredMapping()
                ->rules(['required', 'string', 'max:50'])
                ->guess(['nim', 'username']),
            ImportColumn::make('program_studi')
                ->label('Program Studi')
                ->exampleHeader('program_studi')
                ->example('TI')
                ->requiredMapping()
                ->rules(['required', 'in:TI,SIB,PPLS'])
                ->guess(['program studi', 'prodi']),
            ImportColumn::make('kelas')
                ->label('Kelas')
                ->exampleHeader('kelas')
                ->example('2A')
                ->requiredMapping()
                ->rules(['required', 'string', 'max:20'])
                ->guess(['kelas', 'class']),
            ImportColumn::make('angkatan')
                ->label('Angkatan')
                ->exampleHeader('angkatan')
                ->example('2024')
                ->requiredMapping()
                ->integer()
                ->rules(['required', 'integer', 'min:2000', 'max:' . ((int) date('Y') + 1)])
                ->guess(['angkatan', 'tahun masuk', 'year']),
            ImportColumn::make('email')
                ->label('Email')
                ->exampleHeader('email')
                ->example('budi.santoso@example.com')
                ->ignoreBlankState()
                ->rules(['nullable', 'email', 'max:255'])
                ->guess(['email', 'e-mail']),
            ImportColumn::make('no_hp')
                ->label('No. HP')
                ->exampleHeader('no_hp')
                ->example('081234567890')
                ->ignoreBlankState()
                ->rules(['nullable', 'string', 'max:20'])
                ->guess(['no hp', 'nomor hp', 'no wa', 'whatsapp', 'phone']),
            ImportColumn::make('skills')
                ->label('Skills')
                ->exampleHeader('skills')
                ->example('PHP,Laravel,MySQL')
                ->array(',')
                ->ignoreBlankState()
                ->rules(['nullable', 'array'])
                ->nestedRecursiveRules(['string', 'max:100'])
                ->guess(['skills', 'skill', 'keahlian']),
            ImportColumn::make('portofolio_url')
                ->label('Link Portofolio')
                ->exampleHeader('portofolio_url')
                ->example('https://portfolio.example.com/budi')
                ->ignoreBlankState()
                ->rules(['nullable', 'url', 'max:255'])
                ->guess(['portofolio', 'portfolio', 'portofolio url', 'portfolio url']),
            ImportColumn::make('linkedin_url')
                ->label('LinkedIn')
                ->exampleHeader('linkedin_url')
                ->example('budi-santoso')
                ->ignoreBlankState()
                ->rules(['nullable', 'string', 'max:255'])
                ->guess(['linkedin', 'linkedin url']),
            ImportColumn::make('github_url')
                ->label('GitHub')
                ->exampleHeader('github_url')
                ->example('budisantoso')
                ->ignoreBlankState()
                ->rules(['nullable', 'string', 'max:255'])
                ->guess(['github', 'github url']),
            ImportColumn::make('dribbble_url')
                ->label('Dribbble')
                ->exampleHeader('dribbble_url')
                ->example('budidesign')
                ->ignoreBlankState()
                ->rules(['nullable', 'string', 'max:255'])
                ->guess(['dribbble', 'dribbble url']),
            ImportColumn::make('kaggle_url')
                ->label('Kaggle')
                ->exampleHeader('kaggle_url')
                ->example('budidata')
                ->ignoreBlankState()
                ->rules(['nullable', 'string', 'max:255'])
                ->guess(['kaggle', 'kaggle url']),
        ];
    }

    /**
     * Resolve rows by NIM so repeated imports update the same student profile.
     *
     * @return StudentProfile
     */
    public function resolveRecord(): StudentProfile
    {
        return StudentProfile::withTrashed()->firstOrNew([
            'nim' => $this->data['nim'],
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
        $body = 'Import data mahasiswa selesai. ' . Number::format($import->successful_rows) . ' baris berhasil diproses.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' baris gagal diimpor.';
        }

        $body .= ' Akun mahasiswa baru dibuat otomatis dengan username = NIM dan password dari NIM.';

        return $body;
    }

    /**
     * Normalize imported values before Filament validates each row.
     */
    protected function beforeValidate(): void
    {
        foreach ([
            'email',
            'no_hp',
            'kelas',
            'portofolio_url',
            'linkedin_url',
            'github_url',
            'dribbble_url',
            'kaggle_url',
        ] as $field) {
            if (blank($this->data[$field] ?? null)) {
                $this->data[$field] = null;
            }
        }

        if (isset($this->data['program_studi'])) {
            $this->data['program_studi'] = Str::upper(trim((string) $this->data['program_studi']));
        }

        if (isset($this->data['nim'])) {
            $this->data['nim'] = trim((string) $this->data['nim']);
        }

        if (isset($this->data['full_name'])) {
            $this->data['full_name'] = trim((string) $this->data['full_name']);
        }

        if (array_key_exists('skills', $this->data)) {
            $this->data['skills'] = collect($this->data['skills'] ?? [])
                ->map(fn(mixed $skill): string => trim((string) $skill))
                ->filter()
                ->unique()
                ->values()
                ->all();
        }
    }

    /**
     * Prepare the related student account before the row is filled.
     */
    protected function beforeFill(): void
    {
        $this->record->user()->associate($this->resolveStudentUser());
    }

    /**
     * Restore soft-deleted student profiles only after validation has passed.
     */
    protected function beforeSave(): void
    {
        if ($this->record->trashed()) {
            $this->record->restore();
        }
    }

    /**
     * Keep the related student account username in sync with the imported NIM.
     */
    protected function afterSave(): void
    {
        $user = $this->record->user;

        if (!$user) {
            return;
        }

        if ($user->username !== $this->record->nim) {
            $user->update(['username' => $this->record->nim]);
        }
    }

    /**
     * Find or create the student account associated with the imported profile.
     *
     * @return User
     */
    protected function resolveStudentUser(): User
    {
        $nim = $this->data['nim'];

        if ($this->record->exists && $this->record->user) {
            $user = $this->record->user;

            if ($user->role !== 'student') {
                $this->failRow("User dengan username {$user->username} bukan role student.");
            }

            return $user;
        }

        $user = User::query()->where('username', $nim)->first();

        if ($user) {
            if ($user->role !== 'student') {
                $this->failRow("Username {$nim} sudah dipakai oleh akun non-student.");
            }

            $linkedProfile = StudentProfile::withTrashed()
                ->where('user_id', $user->id)
                ->first();

            if ($linkedProfile && (!$this->record->exists || $linkedProfile->getKey() !== $this->record->getKey())) {
                $this->failRow("Username {$nim} sudah terhubung ke profil mahasiswa lain.");
            }

            return $user;
        }

        return User::create([
            'username' => $nim,
            'password' => Hash::make($nim),
            'role' => 'student',
            'is_active' => true,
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
            'nim' => $message,
        ]);
    }
}
