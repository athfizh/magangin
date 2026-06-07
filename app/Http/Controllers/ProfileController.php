<?php

namespace App\Http\Controllers;

use App\Models\InternshipApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use App\Models\StudentProfile;

class ProfileController extends Controller
{

    /**
     * Display the user's profile.
     */
    public function show(Request $request)
    {
        $user = auth()->user();
        $profile = $user->studentProfile;
        $isStudent = ($user->role === 'student');

        $tab = $request->query('tab', 'ringkasan');

        $applications = [];
        $periods = [];
        $logbooks = collect();
        $activeApplication = null;
        $canCreateLogbook = false;

        if ($tab === 'ringkasan') {
            $activeApplication = $user->internshipApplications()
                ->where('status', 'accepted')
                ->with(['lecturer', 'mentor', 'vacancy.mitra'])
                ->latest()
                ->first();
        }

        if ($tab === 'status') {
            $query = $user->internshipApplications()->with([
                'vacancy.mitra',
                'internshipPeriod',
                'lecturer',
                'mentor',
            ]);
            if ($request->filled('filter_status')) {
                $query->where('status', $request->filter_status);
            }
            if ($request->filled('period_id')) {
                $query->where('period_id', $request->period_id);
            }
            $applications = $query->orderBy('created_at', 'desc')->get();
            $periods = \App\Models\InternshipPeriod::orderBy('start_date', 'desc')->get();
        }

        if ($tab === 'logbooks') {
            $periods = \App\Models\InternshipPeriod::orderBy('start_date', 'desc')->get();

            // Ambil semua logbook milik mahasiswa ini, eager-load activities
            $applicationQuery = $user->internshipApplications()->where('status', 'accepted');

            if ($request->filled('period_id')) {
                $applicationQuery->where('period_id', $request->period_id);
            }

            $application = $applicationQuery->first();
            $canCreateLogbook = (bool) $application;

            if ($application) {
                $query = \App\Models\Logbook::where('application_id', $application->id)
                    ->with('activities')
                    ->orderBy('start_date', 'desc');

                // Filter by status logbook
                if ($request->filled('filter_status')) {
                    $query->where('status', $request->filter_status);
                }

                // Filter by periode (melalui application yang ada period_id-nya)
                if ($request->filled('period_id')) {
                    $query->whereHas('application', fn($q) => $q->where('period_id', $request->period_id));
                }

                $logbooks = $query->get();
            }
        }

        return view('profile.index', compact('user', 'profile', 'isStudent', 'tab', 'applications', 'periods', 'logbooks', 'activeApplication', 'canCreateLogbook'));
    }

    /**
     * Show the form for editing the profile.
     */
    public function edit()
    {
        $user = auth()->user();
        $profile = $user->studentProfile;
        $isStudent = ($user->role === 'student');

        return view('profile.edit', compact('user', 'profile', 'isStudent'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request)
    {
        $user = auth()->user();
        $isAdmin = ($user->role === 'admin');
        $profile = $user->studentProfile;
        $profileId = $profile ? $profile->id : null;

        // Base validation rules depending on role
        if ($isAdmin) {
            $rules = [
                'full_name' => 'required|string|max:255',
                'nim' => 'required|string|unique:student_profiles,nim,' . $profileId,
                'program_studi' => 'nullable|string|max:255',
                'kelas' => 'nullable|string|max:20',
                'angkatan' => 'nullable|integer|min:2000',

                'email' => 'nullable|email|unique:student_profiles,email,' . $profileId,
                'no_hp' => 'nullable|string|max:255',
                'photo_path' => 'nullable|image|max:2048',
                'cv_path' => 'nullable|mimes:pdf|max:5120',
                'khs_path' => 'nullable|mimes:pdf|max:5120',
                'portofolio_url' => 'nullable|url',
                'linkedin_url' => 'nullable|url',
                'github_url' => 'nullable|url',
                'dribbble_url' => 'nullable|url',
                'kaggle_url' => 'nullable|url',
                'skills' => 'nullable|array',
                'skills.*' => 'string',
            ];

            $rules['signature_data'] = 'nullable|string';
        } else {
            // Student rules
            $rules = [
                'email' => 'nullable|email|unique:student_profiles,email,' . $profileId,
                'no_hp' => 'nullable|string|max:255',
                'photo_path' => 'nullable|image|max:2048',
                'cv_path' => 'nullable|mimes:pdf|max:5120',
                'khs_path' => 'nullable|mimes:pdf|max:5120',
                'portofolio_url' => 'nullable|url',
                'linkedin_url' => 'nullable|url',
                'github_url' => 'nullable|url',
                'dribbble_url' => 'nullable|url',
                'kaggle_url' => 'nullable|url',
                'skills' => 'nullable|array',
                'skills.*' => 'string',
            ];

            $rules['signature_data'] = 'nullable|string';
        }

        // Apply validation
        $validated = $request->validate($rules);

        // Ensure skills is processed even if empty (all tags removed)
        $validated['skills'] = $request->input('skills', []);

        // Handle File Uploads
        if ($request->hasFile('photo_path')) {
            if ($profile && $profile->photo_path) {
                Storage::disk('public')->delete($profile->photo_path);
            }
            $validated['photo_path'] = $request->file('photo_path')->store('photos', 'public');
        }

        if ($request->hasFile('cv_path')) {
            if ($profile && $profile->cv_path) {
                Storage::disk('public')->delete($profile->cv_path);
            }
            $validated['cv_path'] = $request->file('cv_path')->store('cv', 'public');
        }

        if ($request->hasFile('khs_path')) {
            if ($profile && $profile->khs_path) {
                Storage::disk('public')->delete($profile->khs_path);
            }
            $validated['khs_path'] = $request->file('khs_path')->store('khs', 'public');
        }

        // Handle Signature (base64)
        if ($request->filled('signature_data')) {
            $base64Image = $request->input('signature_data');
            
            // Periksa format base64
            if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
                $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);
                $type = strtolower($type[1]); // png, jpg, jpeg, gif
                
                if (in_array($type, ['png', 'jpg', 'jpeg', 'gif'])) {
                    $base64Image = str_replace(' ', '+', $base64Image);
                    $imageData = base64_decode($base64Image);
                    
                    if ($imageData !== false) {
                        $fileName = 'signature_' . time() . '.' . $type;
                        $filePath = 'student/signature/' . $fileName;
                        
                        // Delete old signature
                        if ($profile && $profile->signature_path) {
                            Storage::disk('public')->delete($profile->signature_path);
                        }
                        
                        Storage::disk('public')->put($filePath, $imageData);
                        $validated['signature_path'] = $filePath;
                    }
                }
            }
        }
        unset($validated['signature_data']); // Tidak perlu disimpan di db

        // Update or Create
        $profileRecord = StudentProfile::updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        // Jika admin mengubah NIM, sync username di tabel users
        if ($isAdmin && isset($validated['nim']) && $profileRecord->wasChanged('nim')) {
            $user->update(['username' => $validated['nim']]);
        }

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Show the student's account settings page.
     */
    public function settings()
    {
        $user = auth()->user();
        $profile = $user->studentProfile;

        return view('profile.settings', compact('user', 'profile'));
    }

    /**
     * Update the student's account password.
     */
    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Password saat ini tidak sesuai.',
            ]);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('profile.settings')
            ->with('success', 'Password berhasil diperbarui.');
    }

    /**
     * Delete the profile (admin only).
     */
    public function destroy()
    {
        $user = auth()->user();
        if ($user->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        if ($user->studentProfile) {
            $user->studentProfile->delete();
        }

        return redirect()->route('profile.show')->with('success', 'Profil berhasil dihapus.');
    }

    /**
     * Show the form for creating a new logbook.
     */
    public function createLogbook()
    {
        $application = auth()->user()->internshipApplications()->where('status', 'accepted')->first();
        $profile = auth()->user()->studentProfile;
        $vacancy = $application?->vacancy;

        return view('profile.create-logbook', compact('profile', 'application', 'vacancy'));
    }

    /**
     * Store a new logbook (draft) along with its activities using batch insert.
     */
    public function storeLogbook(Request $request)
    {
        $request->validate([
            'activities' => 'required|array|min:1',
            'activities.*.date' => 'required|date',
            'activities.*.start_time' => 'required',
            'activities.*.end_time' => 'required',
            'activities.*.activity' => 'nullable|string|max:1000',
        ]);

        $application = auth()->user()->internshipApplications()->where('status', 'accepted')->firstOrFail();
        $profile = auth()->user()->studentProfile;

        // Tentukan status dari tombol mana yang ditekan
        $status = $request->input('action') === 'submit' ? 'submitted' : 'draft';

        if ($status === 'submitted' && empty($profile->signature_path)) {
            return redirect()->back()->with('error', 'Anda harus mengatur tanda tangan di profil terlebih dahulu sebelum mengirim logbook.')->withInput();
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $application, $status) {
            $activityDates = collect($request->activities)
                ->pluck('date')
                ->filter()
                ->sort()
                ->values();

            // 1. Simpan logbook (header)
            $logbook = \App\Models\Logbook::create([
                'application_id' => $application->id,
                'start_date' => $activityDates->first(),
                'end_date' => $activityDates->last(),
                'status' => $status,
                'student_submitted_at' => $status === 'submitted' ? now() : null,
            ]);

            // 2. Batch insert semua aktivitas sekaligus
            $now = now();
            $activities = collect($request->activities)
                ->filter(fn($row) => !empty($row['date']))
                ->map(fn($row) => [
                    'logbook_id' => $logbook->id,
                    'date' => $row['date'],
                    'start_time' => $row['start_time'],
                    'end_time' => $row['end_time'],
                    'activity' => $row['activity'] ?? '',
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
                ->values()
                ->toArray();

            \App\Models\LogbookActivity::insert($activities);
        });

        $message = $status === 'submitted'
            ? 'Logbook berhasil disubmit dan dikirim ke Dosen Pembimbing.'
            : 'Logbook berhasil disimpan sebagai Draft.';

        return redirect()
            ->route('profile.show', ['tab' => 'logbooks'])
            ->with('success', $message);
    }

    /**
     * Show (and optionally edit) a single logbook.
     * Draft & Rejected → editable; Submitted & Approved → read-only.
     */
    public function showLogbook(\App\Models\Logbook $logbook)
    {
        // Pastikan logbook milik user yang login
        $application = auth()->user()->internshipApplications()->where('status', 'accepted')->first();
        abort_if(!$application || $logbook->application_id !== $application->id, 403);

        $profile = auth()->user()->studentProfile;
        $vacancy = $application->vacancy;
        $editable = in_array($logbook->status, ['draft', 'rejected']);

        $logbook->load('activities');

        return view('profile.show-logbook', compact('logbook', 'profile', 'vacancy', 'application', 'editable'));
    }

    /**
     * Update a logbook (only allowed when status is draft or rejected).
     */
    public function updateLogbook(Request $request, \App\Models\Logbook $logbook)
    {
        $application = auth()->user()->internshipApplications()->where('status', 'accepted')->first();
        abort_if(!$application || $logbook->application_id !== $application->id, 403);
        abort_if(!in_array($logbook->status, ['draft', 'rejected']), 403);

        $request->validate([
            'activities' => 'required|array|min:1',
            'activities.*.date' => 'required|date',
            'activities.*.start_time' => 'required',
            'activities.*.end_time' => 'required',
            'activities.*.activity' => 'nullable|string|max:1000',
        ]);

        $profile = auth()->user()->studentProfile;
        
        $status = $request->input('action') === 'submit' ? 'submitted' : 'draft';
        
        if ($status === 'submitted' && empty($profile->signature_path)) {
            return redirect()->back()->with('error', 'Anda harus mengatur tanda tangan di profil terlebih dahulu sebelum mengirim logbook.')->withInput();
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $logbook, $status) {
            $activityDates = collect($request->activities)
                ->pluck('date')
                ->filter()
                ->sort()
                ->values();

            $logbook->update([
                'start_date' => $activityDates->first(),
                'end_date' => $activityDates->last(),
                'status' => $status,
                'student_submitted_at' => $status === 'submitted' ? now() : $logbook->student_submitted_at,
            ]);

            // Hapus semua aktivitas lama, batch-insert yang baru
            $logbook->activities()->delete();

            $now = now();
            $activities = collect($request->activities)
                ->filter(fn($row) => !empty($row['date']))
                ->map(fn($row) => [
                    'logbook_id' => $logbook->id,
                    'date' => $row['date'],
                    'start_time' => $row['start_time'],
                    'end_time' => $row['end_time'],
                    'activity' => $row['activity'] ?? '',
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
                ->values()
                ->toArray();

            \App\Models\LogbookActivity::insert($activities);
        });

        $message = $status === 'submitted'
            ? 'Logbook berhasil disubmit dan dikirim ke Dosen Pembimbing.'
            : 'Logbook berhasil disimpan sebagai Draft.';

        return redirect()
            ->route('profile.show', ['tab' => 'logbooks'])
            ->with('success', $message);
    }

    public function destroyLogbook(\App\Models\Logbook $logbook)
    {
        $user = auth()->user();
        
        // Ensure logbook belongs to student's application
        $application = $user->internshipApplications()->where('id', $logbook->application_id)->first();
        if (!$application) {
            abort(403, 'Unauthorized action.');
        }

        $logbook->activities()->delete();
        $logbook->delete();

        return redirect()
            ->route('profile.show', ['tab' => 'logbooks'])
            ->with('success', 'Logbook berhasil dihapus.');
    }
}
