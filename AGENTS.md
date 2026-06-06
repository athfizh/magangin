# AGENTS.md — Panduan AI untuk Project MAGANGIN

> File ini adalah **konteks wajib** bagi model AI (GitHub Copilot, Cursor, Claude, Gemini, dll.)
> yang bekerja di project ini. Baca seluruh dokumen ini sebelum membuat, mengubah, atau
> menghapus kode apapun.

---

## 1. Gambaran Umum Project

**MAGANGIN** adalah Sistem Informasi Manajemen Magang berbasis web untuk Jurusan Teknologi
Informasi. Dibangun dengan **Laravel 13 + Filament v4 + Tailwind CSS v4**.

### Tujuan Sistem
- Mahasiswa melihat mitra/lowongan, mengisi profil, mengupload CV & KHS, membubuhkan tanda tangan, mendaftar magang, dan mengisi logbook
- Admin (staf jurusan) mengelola data master seperti mahasiswa, dosen, mentor, mitra, periode, dan lowongan
- Koordinator (Koordinator Magang) mengelola lowongan, mitra, dosen, mentor, dan memproses pendaftaran magang
- Dosen (Dosen Pembimbing) memantau mahasiswa bimbingan dan memvalidasi logbook
- Mentor industri memantau mahasiswa bimbingan dari mitra dan memvalidasi logbook

---

## 2. Tech Stack

| Layer | Teknologi | Versi |
|---|---|---|
| Backend | Laravel | `^13.0` |
| Admin Panel | Filament | `^4.0` |
| Frontend Styling | Tailwind CSS | `^4.0` (via `@tailwindcss/vite`) |
| Frontend Build | Vite | `^8.0` |
| PDF Export | DomPDF | `barryvdh/laravel-dompdf ^3.1` |
| Signature Pad | Filament Autograph | `saade/filament-autograph ^4.1` |
| Database | SQLite (dev) / MySQL (prod) | - |
| PHP | - | `^8.3` |

---

## 3. Arsitektur Role & Panel

Project ini memiliki **5 role** dengan akses berbeda:

| Role DB | Panel Filament | URL Panel | Model Login |
|---|---|---|---|
| `admin` | Admin | `/admin` | Filament Login |
| `supervisor` | Dosen | `/dosen` | Filament Login |
| `intern_coordinator` | Koordinator + Dosen | `/koordinator`, `/dosen` | Filament Login |
| `mentor` | Mentor | `/mentor` | Filament Login |
| `student` | — (web biasa) | `/profile`, `/` | Custom Login |

### Catatan Penting
- **Student tidak menggunakan panel Filament** — mereka menggunakan halaman web blade biasa
- Login custom `/login` terutama untuk student; akun panel login melalui path Filament sesuai role (`/admin`, `/dosen`, `/koordinator`, `/mentor`)
- `username` di tabel `users` = NIM mahasiswa (auto-generated saat data mahasiswa dibuat)
- Akun mahasiswa baru dari import CSV memakai `username = NIM` dan password awal = NIM (hashed)
- Akun mahasiswa baru dari create manual admin memakai password acak 12 karakter dan ditampilkan sekali lewat notifikasi persistent
- Role `intern_coordinator` dapat masuk ke panel koordinator dan panel dosen jika memiliki profil dosen

---

## 4. Struktur Direktori

```
app/
├── Filament/
│   ├── Auth/                          # Custom login page Filament (shared)
│   ├── Resources/                     # Resources ADMIN panel
│   │   ├── StudentProfileResource.php
│   │   ├── DosenResource.php
│   │   ├── MentorResource.php
│   │   ├── MitraResource.php
│   │   ├── InternshipPeriodResource.php
│   │   └── VacancyResource.php
│   ├── Imports/
│   │   └── StudentProfileImporter.php # Import CSV mahasiswa via Filament ImportAction
│   ├── Dosen/                         # Khusus panel DOSEN
│   │   ├── Pages/EditProfile.php
│   │   ├── Resources/                 # MahasiswaBimbinganResource, Logbooks/LogbookResource
│   │   └── Widgets/
│   ├── Koordinator/                   # Khusus panel KOORDINATOR
│   │   ├── Resources/                 # Dosens, Mentors, Mitras, Vacancies, InternshipApplications
│   │   └── Widgets/
│   ├── Mentor/                        # Khusus panel MENTOR INDUSTRI
│   │   ├── Pages/EditProfile.php
│   │   ├── Resources/                 # MahasiswaBimbingan, Logbooks
│   │   └── Widgets/
│   └── Widgets/                       # Widgets panel ADMIN
├── Forms/
│   └── Components/SignaturePad.php    # Komponen tanda tangan custom
├── Http/
│   ├── Controllers/
│   │   ├── Auth/LoginController.php   # Login/logout student
│   │   ├── HomeController.php         # Landing + lowongan aktif
│   │   ├── InternshipController.php   # Detail lowongan + apply
│   │   ├── LowonganController.php     # Listing lowongan
│   │   ├── MitraController.php        # Listing mitra
│   │   ├── LogbookPdfController.php   # Export PDF logbook
│   │   └── ProfileController.php      # Profil, status pendaftaran, logbook mahasiswa
│   └── Middleware/
│       ├── EnsureRole.php             # Guard: cek role sebelum akses panel
│       ├── FilamentAuthenticate.php   # Redirect ke login jika belum auth
│       └── RedirectNonStudentToDashboard.php  # alias: 'student.only'
├── Models/
│   ├── User.php                       # Auth model, implements FilamentUser
│   ├── StudentProfile.php             # Profil mahasiswa (1-to-1 dengan User)
│   ├── Dosen.php
│   ├── Mentor.php
│   ├── Mitra.php
│   ├── InternshipPeriod.php
│   ├── Vacancy.php
│   ├── InternshipApplication.php
│   ├── Logbook.php
│   └── LogbookActivity.php
└── Providers/
    └── Filament/
        ├── AdminPanelProvider.php
        ├── DosenPanelProvider.php
        ├── KoordinatorPanelProvider.php
        └── MentorPanelProvider.php

resources/
├── css/
│   ├── app.css                        # Tailwind entry point utama
│   └── filament/admin/theme.css       # Override tema Filament admin panel
├── js/app.js
└── views/
    ├── layouts/main.blade.php         # Layout utama untuk halaman student
    ├── home.blade.php                 # Landing page
    ├── lowongan/index.blade.php       # Daftar lowongan
    ├── mitra/index.blade.php          # Daftar perusahaan mitra
    ├── vacancy-detail.blade.php       # Detail lowongan + apply
    ├── profile/
    │   ├── index.blade.php            # Profil, status pendaftaran, daftar logbook
    │   ├── edit.blade.php             # Form edit profil student
    │   ├── create-logbook.blade.php
    │   └── show-logbook.blade.php
    ├── pdf/logbook-out.blade.php      # Template export PDF logbook
    ├── forms/components/signature-pad.blade.php
    ├── components/navbar.blade.php
    ├── components/footer.blade.php
    └── auth/login.blade.php

database/
└── migrations/
    ├── ..._create_users_table.php
    ├── ..._create_student_profiles_table.php
    ├── ..._create_mitras_table.php
    ├── ..._create_mentors_table.php
    ├── ..._create_dosens_table.php
    ├── ..._create_internship_periods_table.php
    ├── ..._create_vacancies_table.php
    ├── ..._create_internship_applications_table.php
    ├── ..._create_logbooks_table.php
    ├── ..._create_logbook_activities_table.php
    └── ..._create_imports/exports/failed_import_rows_tables.php

routes/
└── web.php                            # Semua route web (tidak ada api.php aktif)
```

---

## 5. Skema Database

### Tabel `users`
```
id          bigint PK
username    string UNIQUE          ← = NIM untuk mahasiswa
password    string (hashed)
role        enum('student','supervisor','intern_coordinator','admin','mentor')
is_active   boolean default true
remember_token
deleted_at  (soft delete)
timestamps
```

### Tabel `student_profiles`
```
id              bigint PK
user_id         FK → users.id (cascade delete)
full_name       string
nim             string UNIQUE
email           string UNIQUE nullable
no_hp           string nullable
program_studi   string nullable      ← enum: 'TI', 'SIB', 'PPLS'
kelas           string(20) nullable
angkatan        year nullable
photo_path      string nullable      ← path relatif di disk 'public'
signature_path  string nullable      ← tanda tangan mahasiswa di disk 'public'
cv_path         string nullable      ← path relatif di disk 'public'
khs_path        string nullable      ← path relatif di disk 'public'
portofolio_url  string nullable
linkedin_url    string nullable
github_url      string nullable
dribbble_url    string nullable
kaggle_url      string nullable
skills          json nullable        ← array of strings
deleted_at      (soft delete)
timestamps
```

> `semester` bukan kolom database. Nilainya dihitung dinamis oleh accessor `StudentProfile::getSemesterAttribute()` dari `angkatan`.

### Tabel `dosens`
```
id              bigint PK
user_id         FK → users.id (cascade delete)
nip             string UNIQUE
full_name       string
program_studi   string
skills          json nullable
phone           string nullable
quota           integer default 5
signature_path  string nullable
deleted_at      (soft delete)
timestamps
```

### Tabel `mitras`
```
id              bigint PK
name            string UNIQUE
address         text nullable
industry_type   string nullable
logo            string nullable      ← path relatif di disk 'public'
deleted_at      (soft delete)
timestamps
```

### Tabel `mentors`
```
id              bigint PK
user_id         FK → users.id (cascade delete)
mitra_id        FK → mitras.id (cascade delete)
full_name       string
signature_path  string nullable
deleted_at      (soft delete)
timestamps
```

### Tabel `internship_periods`
```
id          bigint PK
name        string UNIQUE
start_date  date
end_date    date
is_active   boolean default false
timestamps
```

### Tabel `vacancies`
```
id              bigint PK
coordinator_id  FK → users.id (cascade delete)
period_id       FK → internship_periods.id nullable (cascade delete)
mitra_id        FK → mitras.id nullable (cascade delete)
position        json
description     text
quota           integer
is_active       boolean default true
end_date        date
timestamps
```

### Tabel `internship_applications`
```
id              bigint PK
period_id       FK → internship_periods.id nullable (cascade delete)
student_id      FK → users.id (cascade delete)
vacancy_id      FK → vacancies.id (cascade delete)
position        string nullable
status          enum('pending','accepted','rejected') default 'pending'
lecturer_id     FK → dosens.id nullable (null on delete)
mentor_id       FK → mentors.id nullable (cascade delete)
applied_at      timestamp
processed_at    timestamp nullable
notes           text nullable
timestamps
```

### Tabel `logbooks`
```
id                    bigint PK
application_id         FK → internship_applications.id (cascade delete)
start_date             date
end_date               date
status                 enum('draft','submitted','approved_by_mentor','approved_by_dosen','rejected') di migration terakhir
student_submitted_at   timestamp nullable
dosen_approved_at      timestamp nullable
mentor_approved_at     timestamp nullable
rejection_notes        text nullable
timestamps
```

### Tabel `logbook_activities`
```
id          bigint PK
logbook_id  FK → logbooks.id (cascade delete)
date        date
start_time  time
end_time    time
activity    text
timestamps
```

### Tabel Infrastruktur Filament/Queue
```
sessions
cache
jobs
imports
failed_import_rows
exports
```

### Relasi
- `User` hasOne `StudentProfile`
- `User` hasOne `Dosen`
- `User` hasOne `Mentor`
- `User` hasMany `InternshipApplication` sebagai student
- `StudentProfile` belongsTo `User`
- `Dosen` belongsTo `User`, hasMany `InternshipApplication` sebagai lecturer
- `Mitra` hasMany `Mentor`, hasMany `Vacancy`, hasManyThrough `InternshipApplication`
- `Mentor` belongsTo `User`, belongsTo `Mitra`, hasMany `InternshipApplication`
- `InternshipPeriod` hasMany `Vacancy` dan `InternshipApplication`
- `Vacancy` belongsTo `User` sebagai coordinator, belongsTo `Mitra`, belongsTo `InternshipPeriod`, hasMany `InternshipApplication`
- `InternshipApplication` belongsTo `User` sebagai student, belongsTo `Vacancy`, `Dosen`, `Mentor`, dan `InternshipPeriod`
- `Logbook` belongsTo `InternshipApplication`, hasMany `LogbookActivity`
- `LogbookActivity` belongsTo `Logbook`
- `users.username` selalu sinkron dengan `student_profiles.nim`

---

## 6. Aturan Business Logic

### 6.1 Sinkronisasi NIM ↔ Username
> **WAJIB dipatuhi.** Ketika NIM di `student_profiles` berubah, `username` di `users`
> HARUS ikut diperbarui secara bersamaan.

Titik sinkronisasi yang sudah ada:
- `EditStudentProfile::afterSave()` → sync setelah edit via Filament admin panel
- `ProfileController::update()` → sync setelah edit via halaman web ketika admin mengubah NIM
- `StudentProfileImporter::afterSave()` → sync setelah import CSV

### 6.2 Reset Password
- Reset password hanya mengupdate kolom `password` di tabel `users`
- Gunakan `Hash::make($newPassword)` — jangan simpan plain text
- Di panel Filament: password baru ditampilkan via `Notification::make()` yang persistent

### 6.3 Upload File
- Semua file disimpan di disk `public` (symlink via `php artisan storage:link`)
- File lama otomatis dihapus oleh model event `saved` di `StudentProfile::booted()`
- Field file mahasiswa: `photo_path`, `signature_path`, `cv_path`, `khs_path`
- Field file lain: `dosens.signature_path`, `mentors.signature_path`, `mitras.logo`
- Path yang disimpan ke DB adalah path **relatif** (bukan URL lengkap)
- Untuk generate URL gunakan `Storage::url($path)` atau `Storage::disk('public')->url($path)`

### 6.4 Soft Delete
- Model yang aktif menggunakan trait `SoftDeletes`: `StudentProfile`, `Dosen`, `Mitra`, dan `Mentor`
- Tabel `users` memiliki kolom `deleted_at`, tetapi model `User` saat ini belum memakai trait `SoftDeletes`
- Tabel `logbooks` saat ini tidak memiliki kolom `deleted_at` pada migration aktif dan model `Logbook` belum memakai trait `SoftDeletes`
- File di storage **tidak dihapus** saat soft delete (agar bisa dipulihkan)

### 6.5 Periode Magang Aktif
- Hanya boleh ada satu `InternshipPeriod` aktif dalam satu waktu
- `InternshipPeriod::booted()` otomatis menonaktifkan periode aktif lain ketika satu periode diset `is_active = true`
- Listing lowongan publik hanya menampilkan lowongan dari periode aktif

### 6.6 Pendaftaran Magang
- Student hanya dapat apply jika profil lengkap: data pribadi, CV, KHS, skills, dan portofolio
- Student tidak boleh punya lebih dari satu lamaran dengan status `pending` atau `accepted`
- Lowongan harus `is_active = true` dan `end_date` belum lewat
- Koordinator memproses pendaftaran dan menetapkan dosen/mentor pembimbing
- Perubahan `lecturer_id` pada `InternshipApplication` otomatis mengatur kuota dosen: decrement dosen baru, increment dosen lama

### 6.7 Logbook
- Student hanya bisa membuat logbook jika punya `InternshipApplication` berstatus `accepted`
- Status logbook yang dipakai UI/controller: `draft`, `submitted`, `revised`, `approved_by_mentor`, `approved_by_dosen`, `rejected`
- **Gotcha saat ini:** migration terakhir enum `logbooks.status` belum menyertakan `revised`, sementara `ProfileController` dan beberapa resource Filament sudah memakai status `revised`. Jika menyentuh flow logbook, selaraskan enum database dan kode aplikasi terlebih dahulu.
- Submit/revisi logbook wajib memiliki `student_profiles.signature_path`
- Export PDF logbook menggunakan `LogbookPdfController` + `barryvdh/laravel-dompdf`

### 6.8 Import CSV Mahasiswa
- Import memakai Filament `ImportAction` melalui `StudentProfileImporter`
- Queue import menggunakan tabel `jobs`; jalankan worker dengan `php artisan queue:work` atau `composer dev`
- Tabel `imports`, `failed_import_rows`, dan `exports` harus sudah dimigrasikan
- Re-import berdasarkan `nim` akan update profil yang sama
- Akun student baru dibuat otomatis dengan `username = NIM`, `password = NIM` (hashed)
- Akun lama yang sudah ada tidak boleh di-reset password-nya saat import ulang

---

## 7. Konvensi Penulisan Kode

### 7.1 PHP / Laravel

#### Model
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NamaModel extends Model
{
    use SoftDeletes;

    /**
     * Kolom yang dapat diisi secara mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'kolom_satu',
        'kolom_dua',
    ];

    /**
     * Casting tipe data.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'field_json' => 'array',
        'field_bool' => 'boolean',
    ];

    /**
     * Relasi: [penjelasan singkat relasi ini].
     *
     * @return BelongsTo<ModelLain, self>
     */
    public function modelLain(): BelongsTo
    {
        return $this->belongsTo(ModelLain::class);
    }
}
```

#### Controller
```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NamaController extends Controller
{
    /**
     * [Deskripsi singkat apa yang dilakukan method ini].
     */
    public function namaMethod(Request $request)
    {
        // Selalu validasi input terlebih dahulu
        $validated = $request->validate([
            'field' => 'required|string|max:255',
        ]);

        // Logic utama
        // ...

        return redirect()->route('nama.route')->with('success', 'Pesan sukses.');
    }
}
```

#### Filament Resource — Page (EditRecord)
```php
<?php

namespace App\Filament\Resources\NamaResource\Pages;

use App\Filament\Resources\NamaResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditNama extends EditRecord
{
    protected static string $resource = NamaResource::class;

    /**
     * Hook yang dijalankan SETELAH record berhasil disimpan.
     * Gunakan untuk side-effects (sync data, kirim notifikasi, dll.).
     */
    protected function afterSave(): void
    {
        $record = $this->getRecord();
        // side-effects di sini
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Data berhasil diperbarui.');
    }
}
```

### 7.2 Naming Conventions

| Jenis | Konvensi | Contoh |
|---|---|---|
| Model | PascalCase singular | `StudentProfile` |
| Migration | snake_case dengan timestamp | `2026_04_13_000000_create_student_profiles_table` |
| Controller | PascalCase + `Controller` | `ProfileController` |
| Route name | snake_case titik-separated | `profile.show`, `profile.edit` |
| Blade view | kebab-case | `edit.blade.php`, `student-profile.blade.php` |
| CSS class (Tailwind) | Tailwind utility, no custom class kecuali perlu | - |
| Filament Resource | PascalCase + `Resource` | `StudentProfileResource` |
| Filament Page | PascalCase + action | `EditStudentProfile`, `CreateStudentProfile` |

### 7.3 Docblock PHP
Setiap method **publik** wajib memiliki docblock minimal:
```php
/**
 * [Deskripsi satu baris apa yang dilakukan method ini].
 *
 * @param  TipeData  $paramName  [Deskripsi parameter jika tidak obvious]
 * @return TipeReturn
 */
```

### 7.4 Blade Views
- Gunakan comment `{{-- Nama Section --}}` untuk memisahkan blok besar
- Tidak ada logika bisnis di blade — hanya presentasi
- Gunakan `@php` block **hanya** untuk persiapan data display (bukan query atau update)
- Helper function di blade harus didefinisikan di dalam `@php` block yang sama, bukan secara global

---

## 8. Panduan Filament v4

### 8.1 Root Namespace per Panel

| Panel | Namespace Resource | Namespace Widget | Namespace Page |
|---|---|---|---|
| Admin | `App\Filament\Resources` | `App\Filament\Widgets` | `App\Filament\Pages` |
| Dosen | `App\Filament\Dosen\Resources` | `App\Filament\Dosen\Widgets` | `App\Filament\Dosen\Pages` |
| Koordinator | `App\Filament\Koordinator\Resources` | `App\Filament\Koordinator\Widgets` | `App\Filament\Koordinator\Pages` |
| Mentor | `App\Filament\Mentor\Resources` | `App\Filament\Mentor\Widgets` | `App\Filament\Mentor\Pages` |

### 8.2 Resource Aktif per Panel

| Panel | Resource/Page Utama |
|---|---|
| Admin | `StudentProfileResource`, `DosenResource`, `MentorResource`, `MitraResource`, `InternshipPeriodResource`, `VacancyResource` |
| Dosen | `MahasiswaBimbinganResource`, `Logbooks/LogbookResource`, `Pages/EditProfile` |
| Koordinator | `Dosens/DosenResource`, `Mentors/MentorResource`, `Mitras/MitraResource`, `Vacancies/VacancyResource`, `InternshipApplications/InternshipApplicationResource` |
| Mentor | `MahasiswaBimbingan/MahasiswaBimbinganResource`, `Logbooks/LogbookResource`, `Pages/EditProfile` |

### 8.3 Membuat Resource Baru

```bash
# Untuk panel admin
php artisan make:filament-resource NamaModel --panel=admin

# Untuk panel dosen
php artisan make:filament-resource NamaModel --panel=dosen

# Untuk panel koordinator
php artisan make:filament-resource NamaModel --panel=koordinator

# Untuk panel mentor
php artisan make:filament-resource NamaModel --panel=mentor
```

### 8.4 Filament v4 API — Hal yang Berbeda dari v3

- `Schema` digunakan, bukan `Form` (`form(Schema $schema): Schema`)
- `Section` diimport dari `Filament\Schemas\Components\Section`
- `Action` dan `BulkAction` diimport dari `Filament\Actions\*` (bukan `Filament\Tables\Actions\*`)
- `discoverResources()` menggunakan path absolut via `app_path()`
- Resource Filament v4 dapat dipisah ke folder `Schemas/`, `Tables/`, `Pages/`, dan `RelationManagers/`
- Import CSV gunakan `Filament\Actions\Imports\Importer` dan `ImportAction`, bukan parser CSV manual

### 8.5 Notifikasi Filament
```php
use Filament\Notifications\Notification;

// Notifikasi sukses biasa
Notification::make()
    ->success()
    ->title('Judul')
    ->body('Pesan opsional.')
    ->send();

// Notifikasi warning yang persist (tidak auto-dismiss)
Notification::make()
    ->warning()
    ->title('Judul')
    ->body('Pesan penting yang harus dibaca user.')
    ->persistent()
    ->send();
```

---

## 9. Panduan Frontend (Blade + Tailwind)

### 9.1 Layout
- Semua halaman student mengextend `layouts.main`
- Gunakan `@section('title', 'Judul Halaman — MAGANGIN')` untuk title tag
- Gunakan `@push('scripts')` untuk JavaScript inline di akhir halaman
- Gunakan `@push('styles')` untuk CSS tambahan (jarang, Tailwind sudah cukup)

### 9.2 Tailwind CSS v4
- Import utama ada di `resources/css/app.css`
- Tidak perlu file config `tailwind.config.js` — Tailwind v4 auto-detect
- Tidak ada `@apply` di Tailwind v4 — gunakan class utility langsung
- Custom theme Filament ada di `resources/css/filament/admin/theme.css`

### 9.3 Komponen UI yang Konsisten
Gunakan pola class berikut untuk konsistensi:

**Input field:**
```html
<input class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-white 
              text-gray-900 outline-none transition-all hover:border-gray-300 
              focus:border-blue-600 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.08)]">
```

**Input read-only (tidak bisa diedit):**
```html
<div class="px-4 py-2.5 border border-gray-200 rounded-lg bg-gray-100 
            text-sm text-slate-800 font-medium cursor-not-allowed">
    {{ $value }}
</div>
```

**Button primary:**
```html
<button class="px-5 py-2.5 rounded-lg text-sm font-medium text-white bg-blue-700 
               border-none cursor-pointer transition-all hover:bg-blue-800 
               focus:outline-none focus:ring-4 focus:ring-blue-100">
    Label
</button>
```

**Button secondary (outline):**
```html
<a class="px-5 py-2.5 rounded-lg text-sm font-medium no-underline text-gray-700 
          bg-white border border-gray-200 transition-colors hover:bg-gray-50">
    Label
</a>
```

**Input dengan prefix (URL/social):**
```html
<div class="flex items-stretch border border-gray-200 rounded-lg overflow-hidden bg-white 
            transition-all hover:border-gray-300 focus-within:border-blue-600 
            focus-within:shadow-[0_0_0_3px_rgba(37,99,235,0.08)]">
    <span class="flex items-center px-3 py-2.5 text-sm font-medium text-slate-500 
                 bg-gray-100 border-r border-gray-200 whitespace-nowrap shrink-0 select-none">
        prefix/
    </span>
    <input class="flex-1 px-3 py-2.5 text-sm bg-transparent text-gray-900 outline-none w-full">
</div>
```

### 9.4 Section Card (halaman profile)
```html
<div class="bg-white border border-gray-200 rounded-xl p-6">
    <!-- Header -->
    <div class="flex items-center gap-3 mb-4">
        <div class="flex items-center justify-center w-10 h-10 rounded-md bg-blue-100">
            <!-- Icon SVG -->
        </div>
        <h2 class="text-base font-medium uppercase text-slate-900">Judul Section</h2>
    </div>
    <!-- Content rows -->
    <div class="flex flex-col sm:flex-row py-4 border-b border-gray-100 gap-1 sm:gap-4">
        <span class="w-full sm:w-1/3 text-sm font-normal text-slate-900">Label</span>
        <span class="flex-1 text-sm font-medium text-gray-900">{{ $value }}</span>
    </div>
</div>
```

---

## 10. Middleware & Keamanan

### Middleware yang Ada

| Alias | Class | Fungsi |
|---|---|---|
| `auth` | Laravel default | Cek user sudah login |
| `guest` | Laravel default | Cek user belum login |
| `student.only` | `RedirectNonStudentToDashboard` | Redirect non-student ke panel masing-masing |
| `EnsureRole:role` | `EnsureRole` | Cek role spesifik untuk akses panel Filament |

### Pola Route yang Benar
```php
// Halaman student — wajib pakai middleware ini
Route::middleware(['auth', 'student.only'])->group(function () {
    Route::get('/halaman', [Controller::class, 'method'])->name('nama.route');
});

// Halaman guest only
Route::middleware('guest')->group(function () {
    Route::get('/login', ...)->name('login');
});
```

---

## 11. Hal yang DILARANG

- ❌ **Jangan** menyimpan plain text password — selalu `Hash::make()`
- ❌ **Jangan** query database langsung di blade — lakukan di Controller atau Model scope
- ❌ **Jangan** menggunakan `email` di tabel `users` untuk login — sistem ini pakai `username`
- ❌ **Jangan** taruh resource Admin di folder `Dosen/` atau sebaliknya — namespace harus sesuai panel
- ❌ **Jangan** taruh resource Mentor di folder `Dosen/`/`Koordinator/` atau sebaliknya — namespace harus sesuai panel
- ❌ **Jangan** update `nim` di `student_profiles` tanpa sync `username` di `users`
- ❌ **Jangan** hardcode URL storage — gunakan `Storage::url($path)`
- ❌ **Jangan** gunakan `email` Laravel default di `users` — tabel ini tidak memiliki kolom email (email ada di `student_profiles`)
- ❌ **Jangan** reset password akun mahasiswa lama ketika import CSV ulang
- ❌ **Jangan** membuat query HTTP/API eksternal di Blade — ambil data di Controller
- ❌ **Jangan** mengubah kuota dosen langsung dari view; perubahan kuota mengikuti assignment `lecturer_id` pada `InternshipApplication`

---

## 12. Checklist Sebelum Commit

- [ ] Apakah semua method publik baru sudah ada docblock?
- [ ] Apakah perubahan NIM sudah di-sync ke `users.username`?
- [ ] Apakah file upload menggunakan disk `public` dengan path relatif?
- [ ] Apakah resource Filament diletakkan di folder yang sesuai dengan panelnya?
- [ ] Apakah route halaman student sudah dilindungi middleware `student.only`?
- [ ] Apakah halaman publik yang boleh diakses guest tetap aman untuk user non-student via `student.only`?
- [ ] Apakah tidak ada logika bisnis di file blade?
- [ ] Apakah Tailwind class sudah mengikuti pola yang konsisten?
- [ ] Jika menambah import/export Filament, apakah migration tabel package dan queue worker sudah diperhatikan?
- [ ] Jika menambah file upload baru, apakah path relatif disimpan dan lifecycle file lama sudah jelas?

---

## 13. Cara Menjalankan Project

```bash
# Install dependensi
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Setup database
php artisan migrate
php artisan storage:link    # WAJIB untuk file upload

# Jalankan development server (semua sekaligus)
composer dev
# atau manual:
php artisan serve
php artisan queue:work
npm run dev
```

---

## 14. UI Skills
Buat UI sesuai standart professional academic web app UI, clean layout, formal but modern design, modern clean UI, responsive layout, soft rounded corners, spacious padding, elegant typography, balanced spacing, and consistent design.

---

## 15. Cara File Ini Digunakan

### Oleh AI Editor (Cursor, GitHub Copilot, dll.)
File `AGENTS.md` di root project secara otomatis dibaca oleh beberapa AI editor sebagai
konteks project. Jika editor kamu tidak membacanya otomatis, tambahkan instruksi ke system
prompt: _"Baca AGENTS.md di root project sebelum menghasilkan kode apapun."_

### Oleh Developer (Tim)
Setiap anggota tim yang menggunakan AI assistant wajib:
1. Menginformasikan AI untuk membaca file ini di awal sesi
2. Mengupdate file ini jika ada perubahan arsitektur, konvensi, atau pola baru yang disepakati

### Update File Ini
Kapan file ini perlu diupdate:
- Menambahkan model/tabel baru → update Seksi 5 & 4
- Menambahkan panel atau role baru → update Seksi 3 & 8
- Menyepakati konvensi UI baru → update Seksi 9
- Menemukan gotcha/bug pola tertentu → tambahkan ke Seksi 11

---
