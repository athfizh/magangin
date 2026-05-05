<?php

namespace App\Http\Controllers;

use App\Models\Vacancy;
use App\Models\InternshipApplication;
use Illuminate\Http\Request;

class InternshipController extends Controller
{
    /**
<<<<<<< Updated upstream
     * Tampilkan halaman list lowongan magang.
=======
     * Tampilkan daftar lowongan magang.
>>>>>>> Stashed changes
     */
    public function index(Request $request)
    {
        $activePeriod = \App\Models\InternshipPeriod::where('is_active', true)->first();

        $query = Vacancy::query()
            ->where('is_active', true)
            ->when($activePeriod, function ($q) use ($activePeriod) {
                return $q->where('period_id', $activePeriod->id);
            }, function ($q) {
                return $q->whereNull('id'); // Jika tidak ada periode aktif, jangan tampilkan data
            })
            ->whereDate('end_date', '>=', now()) // Hanya lowongan yang belum ditutup
            ->with('coordinator');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

<<<<<<< Updated upstream
        $vacancies = $query->orderBy('created_at', 'desc')->paginate(12);

        return view('vacancies.index', compact('vacancies'));
=======
        $vacancies = $query->orderBy('created_at', 'desc')->paginate(9);

        return view('list_lowongan', compact('vacancies'));
>>>>>>> Stashed changes
    }

    /**
     * Tampilkan halaman detail lowongan magang.
     *
     * @param  Vacancy  $vacancy
     * @return \Illuminate\View\View
     */
    public function show(Vacancy $vacancy)
    {
        $profile     = null;
        $existingApp = null;
        $hasApplied  = false;

        if (auth()->check() && auth()->user()->role === 'student') {
            $profile = auth()->user()->studentProfile;

            $existingApp = InternshipApplication::where('student_id', auth()->id())
                ->whereIn('status', ['pending', 'accepted'])
                ->first();

            $hasApplied = InternshipApplication::where('student_id', auth()->id())
                ->where('vacancy_id', $vacancy->id)
                ->exists();
        }

        return view('vacancy-detail', compact('vacancy', 'profile', 'existingApp', 'hasApplied'));
    }

    /**
     * Proses mendaftar magang.
     */
    public function apply(Request $request, Vacancy $vacancy)
    {
        // Pastikan hanya mahasiswa yang bisa apply
        if (auth()->user()->role !== 'student') {
            return back()->with('error', 'Hanya mahasiswa yang dapat melamar.');
        }

        $request->validate([
            'position' => 'required|string',
        ], [
            'position.required' => 'Silakan pilih posisi yang ingin Anda lamar.'
        ]);

        $validPositions = array_map(fn($p) => is_array($p) ? $p['name'] ?? '' : $p, $vacancy->position ?? []);
        if (!in_array($request->position, $validPositions)) {
            return redirect()->route('vacancies.show', $vacancy)->with('error', 'Posisi yang Anda pilih tidak valid atau tidak tersedia.');
        }

        $user = auth()->user();
        $userId = $user->id;

        // Cek kelengkapan profil mahasiswa
        $profile = $user->studentProfile;

        if (!$profile) {
            return redirect()->route('vacancies.show', $vacancy)->with('error', 'Anda harus melengkapi profil terlebih dahulu sebelum dapat melamar magang. Silakan melengkapi data di halaman Profil.');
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
            return redirect()->route('vacancies.show', $vacancy)->with('error', 'Profil Anda belum lengkap. Informasi pribadi, dokumen wajib (CV & KHS), keahlian, dan link portofolio wajib diisi sebelum melamar magang.');
        }
        // 1. Cek apakah mahasiswa masih memiliki lamaran yang pending atau accepted
        $existingApp = InternshipApplication::where('student_id', $userId)
            ->whereIn('status', ['pending', 'accepted'])
            ->first();

        if ($existingApp) {
            return redirect()->route('vacancies.show', $vacancy)->with('error', 'Anda masih memiliki lamaran yang sedang diproses atau sudah diterima. Anda baru bisa melamar ke tempat lain jika status pendaftaran sebelumnya Ditolak.');
        }

        // 2. Cek apakah vacancy masih aktif
        if (!$vacancy->is_active || $vacancy->end_date < now()->startOfDay()) {
            return redirect()->route('vacancies.show', $vacancy)->with('error', 'Mohon maaf, lowongan ini sudah ditutup atau tidak aktif.');
        }

        // Buat aplikasi baru
        InternshipApplication::create([
            'student_id' => $userId,
            'vacancy_id' => $vacancy->id,
            'period_id'  => $vacancy->period_id ?? \App\Models\InternshipPeriod::where('is_active', true)->value('id'),
            'position'   => $request->position,
            'status'     => 'pending',
        ]);

        return redirect()->route('vacancies.show', $vacancy)->with('success', 'Berhasil melamar ke ' . $vacancy->company_name . '!');
    }
}
