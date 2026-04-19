<?php

namespace App\Http\Controllers;

use App\Models\Vacancy;
use App\Models\InternshipApplication;
use Illuminate\Http\Request;

class InternshipController extends Controller
{
    /**
     * Proses mendaftar magang.
     */
    public function apply(Request $request, Vacancy $vacancy)
    {
        // Pastikan hanya mahasiswa yang bisa apply
        if (auth()->user()->role !== 'student') {
            return back()->with('error', 'Hanya mahasiswa yang dapat melamar.');
        }

        $user = auth()->user();
        $userId = $user->id;

        // Cek kelengkapan profil mahasiswa
        $profile = $user->studentProfile;

        if (!$profile) {
            return redirect(url()->previous() . '#lowongan')->with('error', 'Anda harus melengkapi profil terlebih dahulu sebelum dapat melamar magang. Silakan melengkapi data di halaman Profil.');
        }

        $isPersonalInfoComplete = !empty($profile->full_name) &&
            !empty($profile->nim) &&
            !empty($profile->email) &&
            !empty($profile->no_hp) &&
            !empty($profile->program_studi) &&
            !empty($profile->kelas) &&
            !empty($profile->angkatan);

        $isDocumentsComplete = !empty($profile->cv_path) && !empty($profile->khs_path);
        $isSkillsComplete = !empty($profile->skills) && is_array($profile->skills) && count($profile->skills) > 0;
        $isPortfolioComplete = !empty($profile->portofolio_url);

        if (!$isPersonalInfoComplete || !$isDocumentsComplete || !$isSkillsComplete || !$isPortfolioComplete) {
            return redirect(url()->previous() . '#lowongan')->with('error', 'Profil Anda belum lengkap. Informasi pribadi, dokumen wajib (CV & KHS), keahlian, dan link portofolio wajib diisi sebelum melamar magang.');
        }
        // 1. Cek apakah mahasiswa masih memiliki lamaran yang pending atau accepted
        $existingApp = InternshipApplication::where('student_id', $userId)
            ->whereIn('status', ['pending', 'accepted'])
            ->first();

        if ($existingApp) {
            return redirect(url()->previous() . '#lowongan')->with('error', 'Anda masih memiliki lamaran yang sedang diproses atau sudah diterima. Anda baru bisa melamar ke tempat lain jika status pendaftaran sebelumnya Ditolak.');
        }

        // 2. Cek apakah vacancy masih aktif
        if (!$vacancy->is_active || $vacancy->end_date < now()->startOfDay()) {
            return redirect(url()->previous() . '#lowongan')->with('error', 'Mohon maaf, lowongan ini sudah ditutup atau tidak aktif.');
        }

        // Buat aplikasi baru
        InternshipApplication::create([
            'student_id' => $userId,
            'vacancy_id' => $vacancy->id,
            'status' => 'pending',
        ]);

        return redirect(url()->previous() . '#lowongan')->with('success', 'Berhasil melamar ke ' . $vacancy->company_name . '!');
    }
}
