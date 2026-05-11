# AGENTS.md — Panduan AI untuk Project MAGANGIN

> File ini adalah **konteks wajib** bagi model AI (GitHub Copilot, Cursor, Claude, Gemini, dll.)
> yang bekerja di project ini. Baca seluruh dokumen ini sebelum membuat, mengubah, atau
> menghapus kode apapun.

---

## 1. Gambaran Umum Project

**MAGANGIN** adalah Sistem Informasi Manajemen Magang berbasis web untuk Jurusan Teknologi
Informasi. Dibangun dengan **Laravel 13 + Filament v4 + Tailwind CSS v4**.

### Tujuan Sistem
- Mahasiswa mengisi profil, mengupload CV & KHS, dan mendaftar magang
- Admin (staf jurusan) mengelola data mahasiswa dan menyetujui pendaftaran
- Koordinator (Koordinator Magang) memantau dan memvalidasi proses magang
- Dosen (Dosen Pembimbing) memantau progres laporan mahasiswa bimbingan

---

## 2. Tech Stack

| Layer | Teknologi | Versi |
|---|---|---|
| Backend | Laravel | `^13.0` |
| Admin Panel | Filament | `^4.0` |
| Frontend Styling | Tailwind CSS | `^4.0` (via `@tailwindcss/vite`) |
| Frontend Build | Vite | `^8.0` |
| Database | SQLite (dev) / MySQL (prod) | - |
| PHP | - | `^8.3` |

---

## 3. Arsitektur Role & Panel

Project ini memiliki **4 role** dengan akses berbeda:

| Role DB | Panel Filament | URL Panel | Model Login |
|---|---|---|---|
| `admin` | Admin | `/admin` | Filament Login |
| `supervisor` | Dosen | `/dosen` | Filament Login |
| `intern_coordinator` | Koordinator | `/koordinator` | Filament Login |
| `student` | — (web biasa) | `/profile`, `/` | Custom Login |

### Catatan Penting
- **Student tidak menggunakan panel Filament** — mereka menggunakan halaman web blade biasa
- Login student di `/login` menggunakan `LoginController` custom
- `username` di tabel `users` = NIM mahasiswa (auto-generated saat data mahasiswa dibuat)
- Password di-generate acak saat pertama kali akun dibuat

---

## 4. Struktur Direktori

```
app/
├── Filament/
│   ├── Auth/                          # Custom login page Filament (shared)
│   ├── Resources/                     # Resources ADMIN panel
│   │   └── StudentProfileResource/    # + Pages/ (Create, Edit, List, View)
│   ├── Dosen/                         # Khusus panel DOSEN
│   │   ├── Resources/
│   │   └── Widgets/
│   ├── Koordinator/                   # Khusus panel KOORDINATOR
│   │   ├── Resources/
│   │   └── Widgets/
│   └── Widgets/                       # Widgets panel ADMIN
├── Http/
│   ├── Controllers/
│   │   ├── Auth/LoginController.php   # Login/logout student
│   │   └── ProfileController.php      # CRUD profil mahasiswa (web)
│   └── Middleware/
│       ├── EnsureRole.php             # Guard: cek role sebelum akses panel
│       ├── FilamentAuthenticate.php   # Redirect ke login jika belum auth
│       └── RedirectNonStudentToDashboard.php  # alias: 'student.only'
├── Models/
│   ├── User.php                       # Auth model, implements FilamentUser
│   └── StudentProfile.php             # Profil mahasiswa (1-to-1 dengan User)
└── Providers/
    └── Filament/
        ├── AdminPanelProvider.php
        ├── DosenPanelProvider.php
        └── KoordinatorPanelProvider.php

resources/
├── css/
│   ├── app.css                        # Tailwind entry point utama
│   └── filament/admin/theme.css       # Override tema Filament admin panel
├── js/app.js
└── views/
    ├── layouts/main.blade.php         # Layout utama untuk halaman student
    ├── home.blade.php                 # Landing page
    ├── profile.blade.php              # Halaman profil student
    ├── edit.blade.php                 # Form edit profil student
    └── auth/login.blade.php           # Halaman login student

database/
└── migrations/
    ├── ..._create_users_table.php
    └── 2026_04_13_000000_create_student_profiles_table.php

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
role        enum('student','supervisor','intern_coordinator','admin')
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
semester        integer nullable
tahun_ajaran    string(20) nullable
photo_path      string nullable      ← path relatif di disk 'public'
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

### Relasi
- `User` hasOne `StudentProfile`
- `StudentProfile` belongsTo `User`
- `users.username` selalu sinkron dengan `student_profiles.nim`

---

## 6. Aturan Business Logic

### 6.1 Sinkronisasi NIM ↔ Username
> **WAJIB dipatuhi.** Ketika NIM di `student_profiles` berubah, `username` di `users`
> HARUS ikut diperbarui secara bersamaan.

Titik sinkronisasi yang sudah ada:
- `EditStudentProfile::afterSave()` → sync setelah edit via Filament admin panel
- `ProfileController::update()` → sync setelah edit via halaman web (admin role)

### 6.2 Reset Password
- Reset password hanya mengupdate kolom `password` di tabel `users`
- Gunakan `Hash::make($newPassword)` — jangan simpan plain text
- Di panel Filament: password baru ditampilkan via `Notification::make()` yang persistent

### 6.3 Upload File
- Semua file disimpan di disk `public` (symlink via `php artisan storage:link`)
- File lama otomatis dihapus oleh model event `saved` di `StudentProfile::booted()`
- Field file: `photo_path`, `cv_path`, `khs_path`
- Path yang disimpan ke DB adalah path **relatif** (bukan URL lengkap)
- Untuk generate URL gunakan `Storage::url($path)` atau `Storage::disk('public')->url($path)`

### 6.4 Soft Delete
- Kedua model (`User`, `StudentProfile`) menggunakan `SoftDeletes`
- File di storage **tidak dihapus** saat soft delete (agar bisa dipulihkan)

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

### 8.2 Membuat Resource Baru

```bash
# Untuk panel admin
php artisan make:filament-resource NamaModel --panel=admin

# Untuk panel dosen
php artisan make:filament-resource NamaModel --panel=dosen

# Untuk panel koordinator
php artisan make:filament-resource NamaModel --panel=koordinator
```

### 8.3 Filament v4 API — Hal yang Berbeda dari v3

- `Schema` digunakan, bukan `Form` (`form(Schema $schema): Schema`)
- `Section` diimport dari `Filament\Schemas\Components\Section`
- `Action` dan `BulkAction` diimport dari `Filament\Actions\*` (bukan `Filament\Tables\Actions\*`)
- `discoverResources()` menggunakan path absolut via `app_path()`

### 8.4 Notifikasi Filament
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
- ❌ **Jangan** update `nim` di `student_profiles` tanpa sync `username` di `users`
- ❌ **Jangan** hardcode URL storage — gunakan `Storage::url($path)`
- ❌ **Jangan** gunakan `email` Laravel default di `users` — tabel ini tidak memiliki kolom email (email ada di `student_profiles`)

---

## 12. Checklist Sebelum Commit

- [ ] Apakah semua method publik baru sudah ada docblock?
- [ ] Apakah perubahan NIM sudah di-sync ke `users.username`?
- [ ] Apakah file upload menggunakan disk `public` dengan path relatif?
- [ ] Apakah resource Filament diletakkan di folder yang sesuai dengan panelnya?
- [ ] Apakah route halaman student sudah dilindungi middleware `student.only`?
- [ ] Apakah tidak ada logika bisnis di file blade?
- [ ] Apakah Tailwind class sudah mengikuti pola yang konsisten?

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
npm run dev
```

---

## 14. Cara File Ini Digunakan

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


