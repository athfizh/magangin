<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\StudentProfile;

class ProfileController extends Controller
{
    // Reminder: Make sure to run `php artisan storage:link` to make the public storage accessible!

    /**
     * Display the user's profile.
     */
    public function show()
    {
        $user = auth()->user();
        $profile = $user->studentProfile;
        $isStudent = ($user->role === 'student');

        return view('profile', compact('user', 'profile', 'isStudent'));
    }

    /**
     * Show the form for editing the profile.
     */
    public function edit()
    {
        $user = auth()->user();
        $profile = $user->studentProfile;
        $isStudent = ($user->role === 'student');

        return view('edit', compact('user', 'profile', 'isStudent'));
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
                'full_name'      => 'required|string|max:255',
                'nim'            => 'required|string|unique:student_profiles,nim,' . $profileId,
                'program_studi'  => 'nullable|string|max:255',
                'kelas'          => 'nullable|string|max:20',
                'semester'       => 'nullable|integer',
                'tahun_ajaran'   => 'nullable|string|max:20',
                
                'email'          => 'required|email|unique:student_profiles,email,' . $profileId,
                'no_hp'          => 'nullable|string|max:255',
                'photo_path'     => 'nullable|image|max:2048',
                'cv_path'        => 'nullable|mimes:pdf|max:5120',
                'khs_path'       => 'nullable|mimes:pdf|max:5120',
                'portofolio_url' => 'nullable|url',
                'linkedin_url'   => 'nullable|url',
                'github_url'     => 'nullable|url',
                'dribbble_url'   => 'nullable|url',
                'kaggle_url'     => 'nullable|url',
                'skills'         => 'nullable|array',
                'skills.*'       => 'string',
            ];
        } else {
            // Student rules
            $rules = [
                'email'          => 'required|email|unique:student_profiles,email,' . $profileId,
                'no_hp'          => 'nullable|string|max:255',
                'photo_path'     => 'nullable|image|max:2048',
                'cv_path'        => 'nullable|mimes:pdf|max:5120',
                'khs_path'       => 'nullable|mimes:pdf|max:5120',
                'portofolio_url' => 'nullable|url',
                'linkedin_url'   => 'nullable|url',
                'github_url'     => 'nullable|url',
                'dribbble_url'   => 'nullable|url',
                'kaggle_url'     => 'nullable|url',
                'skills'         => 'nullable|array',
                'skills.*'       => 'string',
            ];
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
}
