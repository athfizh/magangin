<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LogbookPdfController;

/*
| Web Routes
*/

use App\Http\Controllers\HomeController;
use App\Http\Controllers\InternshipController;

// Home / Landing Page
// Middleware 'student.only': non-student yang sudah login diarahkan ke panel mereka.
Route::get('/', [HomeController::class, 'index'])->middleware('student.only')->name('home');

<<<<<<< Updated upstream
// Halaman List Lowongan (bisa diakses siapa saja, termasuk guest)
Route::get('/vacancies', [InternshipController::class, 'index'])->middleware('student.only')->name('vacancies.index');
=======
// Halaman List Lowongan
Route::get('/list_lowongan', [InternshipController::class, 'index'])->middleware('student.only')->name('list_lowongan.index');
>>>>>>> Stashed changes

// Halaman Detail Lowongan (bisa diakses siapa saja, termasuk guest)
Route::get('/vacancies/{vacancy}', [InternshipController::class, 'show'])->middleware('student.only')->name('vacancies.show');

// Authentication Routes (hanya untuk guest / belum login)
Route::middleware('guest')->group(function () {
    // Halaman login utama — hanya untuk student, supervisor, intern_coordinator
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');
});

// Logout (semua role)
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Profile Routes (khusus student yang sudah login)
// - 'auth'         : harus sudah login
// - 'student.only' : hanya role student yang boleh, role lain → redirect ke panel
Route::middleware(['auth', 'student.only'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/profile/logbooks/create', [ProfileController::class, 'createLogbook'])->name('profile.logbooks.create');
    Route::post('/profile/logbooks', [ProfileController::class, 'storeLogbook'])->name('profile.logbooks.store');
    Route::get('/profile/logbooks/{logbook}', [ProfileController::class, 'showLogbook'])->name('profile.logbooks.show');
    Route::put('/profile/logbooks/{logbook}', [ProfileController::class, 'updateLogbook'])->name('profile.logbooks.update');

    // Internship Routes
    Route::post('/vacancies/{vacancy}/apply', [InternshipController::class, 'apply'])->name('vacancies.apply');
});

// ─── PDF Routes (semua role yang sudah login) ─────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/logbooks/{logbook}/pdf', [LogbookPdfController::class, 'download'])
        ->name('logbooks.pdf');
});