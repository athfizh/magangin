<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class StudentProfile extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Kolom-kolom yang menyimpan path file di disk 'public'.
     * Dijadikan konstanta agar mudah diubah jika ada field baru.
     *
     * @var array<string>
     */
    protected const FILE_FIELDS = ['photo_path', 'cv_path', 'khs_path', 'signature_path'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'full_name',
        'nim',
        'email',
        'no_hp',
        'program_studi',
        'kelas',
        'angkatan',
        'photo_path',
        'cv_path',
        'khs_path',
        'portofolio_url',
        'linkedin_url',
        'github_url',
        'dribbble_url',
        'kaggle_url',
        'skills',
        'signature_path',
    ];

    /**
     * Hitung semester secara dinamis berdasarkan angkatan.
     *
     * @return int|null
     */
    public function getSemesterAttribute(): ?int
    {
        if (!$this->angkatan) {
            return null;
        }

        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n');
        
        $yearDiff = $currentYear - $this->angkatan;
        
        // Asumsi mulai kuliah bulan September (Bulan ke-9). Jika bulan saat ini >= 8, maka dihitung masuk semester ganjil tahun tersebut.
        $semester = ($yearDiff * 2) + ($currentMonth >= 8 ? 1 : 0);

        return max(1, $semester);
    }

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'skills' => 'array',
    ];

    /**
     * Daftarkan event hooks untuk manajemen file otomatis.
     *
     * Event yang digunakan:
     * - saved: dipanggil setelah setiap update record. Jika field file
     *   (photo_path, cv_path, khs_path) berubah, file lama di storage
     *   akan dihapus otomatis.
     *
     * Catatan: model ini menggunakan SoftDeletes. Ketika record di-soft-delete,
     * file di storage TIDAK dihapus agar data bisa dipulihkan jika diperlukan.
     *
     * @return void
     */
    protected static function booted(): void
    {
        /**
         * Hook: setelah record disimpan (create atau update).
         *
         * Cek setiap field file apakah berubah:
         * - Jika user menghapus file  → nilai lama ada, nilai baru null → hapus file lama
         * - Jika user mengganti file  → nilai lama ada, nilai baru berbeda → hapus file lama
         * - Jika tidak ada perubahan  → skip
         *
         * Menggunakan wasChanged() & getOriginal() dari Eloquent dirty tracking.
         */
        static::saved(function (StudentProfile $profile): void {
            foreach (self::FILE_FIELDS as $field) {
                // Lewati jika field ini tidak diubah pada save ini
                if (!$profile->wasChanged($field)) {
                    continue;
                }

                $oldPath = $profile->getOriginal($field); // nilai sebelum update
                $newPath = $profile->getAttribute($field); // nilai setelah update

                // Hapus file lama hanya jika memang ada file sebelumnya
                // dan file tersebut berbeda dari yang baru (atau sudah dihapus / null)
                if ($oldPath && $oldPath !== $newPath) {
                    self::deleteFileFromStorage($oldPath);
                }
            }
        });
    }

    /**
     * Hapus satu file dari disk 'public' berdasarkan path relatifnya.
     *
     * Menggunakan Storage::disk('public') karena seluruh upload
     * (photo, cv, khs) dikonfigurasi ke disk yang sama di form resource.
     *
     * @param  string  $path  Path relatif terhadap root disk 'public'
     * @return void
     */
    protected static function deleteFileFromStorage(string $path): void
    {
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Relasi ke User pemilik profil ini.
     *
     * @return BelongsTo<User, StudentProfile>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
