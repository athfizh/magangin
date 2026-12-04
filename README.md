# MAGANGIN — Platform Magang JTI Polinema

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Filament](https://img.shields.io/badge/Filament_v3-FDAE4B?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)

**Platform pengajuan magang untuk mahasiswa JTI Politeknik Negeri Malang dan perusahaan mitra.** Menghubungkan mahasiswa dengan industri melalui alur pendaftaran, verifikasi berkas, dan pengelolaan penempatan dalam satu sistem berbasis panel.

[![GitHub last commit](https://img.shields.io/github/last-commit/athfizh/magangin?style=flat-square&color=f472b6)](https://github.com/athfizh/magangin)
[![Repo size](https://img.shields.io/github/repo-size/athfizh/magangin?style=flat-square&color=60a5fa)](https://github.com/athfizh/magangin)

> Dokumen di bawah ini adalah **panduan kerja tim**: standar instalasi, konvensi kode, pembuatan resource Filament, dan pembuatan CRUD native. Tujuannya agar setiap anggota tim bekerja dengan pola yang sama.

---

<!-- ============================================================
     FOOTER: tempel blok di bawah ini di PALING BAWAH file README
     ============================================================ -->

---

## 🛠️ Tech Stack

| Layer | Teknologi |
|---|---|
| **Framework** | Laravel 11 |
| **Admin Panel** | Filament v3 (multi-panel: Admin, Karyawan/HR) |
| **Language** | PHP 8.2+ |
| **Database** | MySQL |
| **Frontend** | Blade, Tailwind CSS, Alpine.js |
| **Asset Tooling** | Vite, NPM |
| **Auth** | Laravel Breeze / Filament Auth |
| **Version Control** | Git & GitHub |

## 📚 Referensi

| Referensi | Tautan |
|---|:---:|
| Laravel Documentation | [Akses Docs](https://laravel.com/docs) |
| Filament Documentation | [Akses Docs](https://filamentphp.com/docs) |
| Tailwind CSS | [Akses Docs](https://tailwindcss.com/docs) |
| Alpine.js | [Akses Docs](https://alpinejs.dev/) |
| PHP Documentation | [Akses Docs](https://www.php.net/docs.php) |
| MySQL Documentation | [Akses Docs](https://dev.mysql.com/doc/) |

---

## 👨‍💻 Author

**Athaulla Hafizh** — D-IV Teknik Informatika, Politeknik Negeri Malang

[![Email](https://img.shields.io/badge/Email-D14836?style=flat-square&logo=gmail&logoColor=white)](mailto:athaullahafizh@gmail.com)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0077B5?style=flat-square&logo=linkedin&logoColor=white)](https://www.linkedin.com/in/athaullahafizh/)
[![Portfolio](https://img.shields.io/badge/Portfolio-111111?style=flat-square&logo=googlechrome&logoColor=white)](https://athfizh.github.io/portofolio-athaulla-hafizh/)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=flat-square&logo=github&logoColor=white)](https://github.com/athfizh)

---

<div align="center">

<sub>🎓 MAGANGIN — internship platform for JTI Polinema students and partner companies</sub>

</div>

## 1. 🚀 Panduan Instalasi & Menjalankan Project

Langkah-langkah berikut digunakan ketika ada anggota tim baru atau ketika ingin melakukan setup ulang project dari awal.

### **Langkah Instalasi**
1. **Clone repository:**
   ```bash
   git clone <URL_REPOSITORY>
   cd magangin
   ```
2. **Install dependency PHP & Node.js:**
   ```bash
   composer install
   npm install
   ```
3. **Konfigurasi Environment:**
   Duplikat file `.env.example` dan ubah namanya menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   Atur koneksi database pada file `.env`. Pastikan database dengan nama `MAGANGIN_db` (atau sesuai keinginan) sudah dibuat di DBMS:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=MAGANGIN_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```
5. **Jalankan Migrasi dan Seeder (Untuk setup Database & User Role Demo)**
   Menjalankan skema database lengkap untuk modul SP, master karyawan, dll. beserta inisiasi akun default sistem.
   ```bash
   php artisan migrate:fresh --seed
   ```
   *Catatan: Sangat dilarang keras menjalankan `migrate:fresh` di server production selain setup awal lokal, karena akan menghapus seluruh data yang sudah ada.*

6. **Jalankan Server:**
   ```bash
   php artisan serve
   ```

### **Akses Tiap Role & Dashboard**
Berdasarkan setup sistem dan multi-panel Filament yang kita gunakan (mengacu pada simulasi authentikasi), berikut adalah detail skema login test case secara umum (sesuaikan ini dengan `DatabaseSeeder` milik temanmu).

Kredensial Login dengan menggunakan kolom `username` (bukan email):
| Dashboard Panel / Role | Contoh URL Endpoint | Contoh Username (Cek Seeder) | Password Default |
|------------------------|---------------------|------------------------------|------------------|
| **Admin Panel**        | `/admin` / `/admin/login` | `admin`                      | `password`       |
| **Karyawan / HR**      | `/karyawan`         | `employee123` / NRP akun     | `password`       |

*(Pastikan developer mengecek class seeder untuk kredensial valid yang tersedia saat di-\`seed\`)*

---

## 2. 🛠 Pembuatan Tabel, Model, Migrasi, & Filament Resource

Jika kamu ditugaskan untuk membuat modul fitur baru, gunakan alur **Filament Support** ini:

### **Langkah 1: Membuat Model & Migrasi**
Gunakan artisan command agar file model dan file migrasi terbuat secara bersamaan:
```bash
php artisan make:model NamaEntitas -m
```
*Contoh: `php artisan make:model Division -m`*

### **Langkah 2: Setup Schema (Tabel)**
Buka folder `database/migrations` dan edit file migrasi terbaru untuk mendefinisikan field ke database:
```php
public function up()
{
    Schema::create('divisions', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->timestamps();
    });
}
```
Lalu eksekusi migrasi ke database MySQL:
```bash
php artisan migrate
```

### **Langkah 3: Konfigurasi Model**
Buka model di `app/Models/NamaEntitas.php` dan atur `$guarded` untuk membuka mass-assignment:
```php
class Division extends Model
{
    use HasFactory;
    
    // Sangat penting agar Filament bisa meng-insert/update data
    protected $guarded = ['id'];
}
```

### **Langkah 4: Membuat Filament Resource**
Men-generate antarmuka Admin (Resource CRUD lengkap otomatis dari Filament):
```bash
php artisan make:filament-resource NamaEntitas
```
*Catatan tambahan*: Jika project ini punya beberapa panel (misal panel Admin vs Karyawan), arahkan pembuatan ke dalam panel spesifik menggunakan opsi tambahan perintah: `php artisan make:filament-resource NamaEntitas --panel=admin`

Ubah form input dan desain column tabel grid pada kelas resource hasil generate (`app/Filament/Resources/NamaEntitasResource.php`).

---

## 3. 📂 Penempatan Kode dan Direktori (Architecture)

Agar struktur tidak berantakan serta konsisten, ikuti standar direktori Laravel kita. Jika belum ada direktorinya, **wajib membuat direktorinya secara manual**:

- 📝 **`app/Models/`**: Definisi relasi, accessors, mutators, dan global scope model database.
- 🎮 **`app/Http/Controllers/`**: Menghandle HTTP Request untuk keperluan custom view/Landing Page yang tidak dipegang oleh Filament.
- 📦 **`app/Filament/Resources/`**: Konfigurasi tabel, form, panel navigasi backoffice milik Filament Admin.
- ⚙️ **`app/Services/`**: (*Buat sendiri foldernya bila perlu!*). Jika Controller mulai terlihat penuh karena code perhitungan kompleks / interaksi ke banyak model, bungkus code rumit tersebut di dalam Class Service (Contoh: `WarningLetterService`).
- 🔗 **`app/Traits/`**: (*Buat sendiri foldernya bila perlu!*). Function-function berulang yang dipakai lintas kelas Controller maupun class Model terkait.
- 🎨 **`resources/views/`**: File `.blade.php` seperti komponen dasar web app (View untuk non-dashboard).
- 💎 **`public/css/` & `public/js/`**: Pisahkan custom style di luar Tailwind dan custom Vanilla JavaScript secara eksternal (Tidak boleh hard code menulis tag `<style>` inline panjang pada `.blade.php`).

---

## 4. 📚 Standar Dokumentasi di Tiap Blok Kode

Standar kolaboratif kita saat memperbarui fitur wajib menyertakan komentar terstruktur agar anggota tim paham maksud logika kode tanpa perlu bertanya.

1. **Gunakan komentar block (PHPDoc) untuk metode terpisah/controller API:**
   ```php
   /**
    * Kalkulasi Masa Berlaku Surat Peringatan (SP) sesuai tingkat sanksi.
    *
    * @param int $sanctionId
    * @return string format(Y-m-d)
    */
   public function calculateWarningLetterExpiry($sanctionId)
   {
       // ...
   }
   ```
2. **Inline Comments pada Logika Penting:** 
   Berikan komentar di *atas* baris pengecualian atau *logic branches* rumit (seperti if/else tebal).
   ```php
   // Jika Karyawan sudah memiliki SP-3 yang aktif, blokir hak pembuatan SP baru
   if ($employee->hasActiveSP3()) {
       return back()->withError(...);
   }
   ```
3. **Clean Code Mindset:** Usahakan penamaan variabel/metode `readable` meskipun sangat panjang (`$punishmentDurationInMonths` lebih baik daripada `$p_drmos`). Ini secara instan mendokumentasikan kode anda.

---

## 5. 🔄 Panduan Membuat Custom Native CRUD (Luar Filament)

Apabila tim perlu page public/custom web application dashboard yang terpisah dari Filament (pure Laravel Native Flow):

### 1. Definisi Route (`routes/web.php`)
Selalu gunakan route resources jika membuat entity CRUD base (untuk menjaga standard naming).
```php
use App\Http\Controllers\JabatanController;

// Secara otomatis menyerap 7 function (index, create, store, show, edit, update, destroy)
Route::resource('jabatan', JabatanController::class);
```

### 2. Buat Controller
Tekan standard perbaikan ini `$ php artisan make:controller JabatanController --resource`, kemudian isi 7 metodenya:
```php
class JabatanController extends Controller
{
    // Menampilkan Tabel Seluruh Data (Read All)
    public function index() {
        $jabatans = Jabatan::latest()->get();
        return view('jabatan.index', compact('jabatans')); 
    }

    // Merender halaman Form Add
    public function create() {
        return view('jabatan.create'); 
    }

    // Melakukan prosess SIMPAN ke tabel (Create)
    public function store(Request $request) {
        $request->validate(['nama_jabatan' => 'required|string']);
        Jabatan::create($request->all());
        
        return redirect()->route('jabatan.index')->with('success', 'Berhasil Ditambah!');
    }

    // Menampilkan halaman khusus satu entitas spesifik saja (Read One)
    public function show(Jabatan $jabatan) {
        // Otomatis men-searching Model karena Route Model Binding
        return view('jabatan.show', compact('jabatan'));
    }

    // Merender halaman Form Edit membawa value entitas itu (Edit Form)
    public function edit(Jabatan $jabatan) {
        return view('jabatan.edit', compact('jabatan'));
    }

    // Memproses data form Update untuk diparsing ke model (Update)
    public function update(Request $request, Jabatan $jabatan) {
        $request->validate(['nama_jabatan' => 'required|string']);
        $jabatan->update($request->all());
        
        return redirect()->route('jabatan.index')->with('success', 'Data Diperbarui!');
    }

    // Action untuk Delete baris (Delete)
    public function destroy(Jabatan $jabatan) {
        $jabatan->delete();
        return redirect()->route('jabatan.index')->with('success', 'Data Dihapus!');
    }
}
```

### 3. Struktur Blade Views (`resources/views/jabatan/`)
Buat set folder khusus view sesuai resource controller:
- `index.blade.php` : Tampilan tabel serta action button (`Create`, `Edit`, `Delete`, `Show`).
- `create.blade.php` : Form yang mengirim `<form method="POST" action="{{ route('jabatan.store') }}">`.
- `edit.blade.php` : Form untuk `<form method="POST" action="{{ route('jabatan.update', $jabatan) }}">` diikuti `@method('PUT')`.
- `show.blade.php` : Tampilan ReadOnly (untuk informasi metadata lengkap seperti tanggal perbaruan dan detailnya).

---

> **🚨 CATATAN KOLABORASI**  
> Gunakan perpaduan Git Branch (`feature/auth`, `feature/warning-letter`, dll). Saat kodingan sudah jalan di PC anda, pastikan push lalu komunikasikan di dalam kelompok untuk di-merge.
> Jika kamu merubah struktur Migration `database/migrations/`, **Wajib lapor di grup tim** bahwa mereka harus `$ php artisan migrate:fresh --seed` kembali.

---

## 🛠️ Tech Stack

| Layer | Teknologi |
|---|---|
| **Framework** | Laravel 11 |
| **Admin Panel** | Filament v3 (multi-panel: Admin, Karyawan/HR) |
| **Language** | PHP 8.2+ |
| **Database** | MySQL |
| **Frontend** | Blade, Tailwind CSS, Alpine.js |
| **Asset Tooling** | Vite, NPM |
| **Auth** | Laravel Breeze / Filament Auth |
| **Version Control** | Git & GitHub |

## 📚 Referensi

| Referensi | Tautan |
|---|:---:|
| Laravel Documentation | [Akses Docs](https://laravel.com/docs) |
| Filament Documentation | [Akses Docs](https://filamentphp.com/docs) |
| Tailwind CSS | [Akses Docs](https://tailwindcss.com/docs) |
| Alpine.js | [Akses Docs](https://alpinejs.dev/) |
| PHP Documentation | [Akses Docs](https://www.php.net/docs.php) |
| MySQL Documentation | [Akses Docs](https://dev.mysql.com/doc/) |

---

## 👨‍💻 Author

**Athaulla Hafizh** — D-IV Teknik Informatika, Politeknik Negeri Malang

[![Email](https://img.shields.io/badge/Email-D14836?style=flat-square&logo=gmail&logoColor=white)](mailto:athaullahafizh@gmail.com)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0077B5?style=flat-square&logo=linkedin&logoColor=white)](https://www.linkedin.com/in/athaullahafizh/)
[![Portfolio](https://img.shields.io/badge/Portfolio-111111?style=flat-square&logo=googlechrome&logoColor=white)](https://athfizh.github.io/portofolio-athaulla-hafizh/)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=flat-square&logo=github&logoColor=white)](https://github.com/athfizh)

---

<div align="center">

<sub>🎓 MAGANGIN — internship platform for JTI Polinema students and partner companies</sub>

</div>

