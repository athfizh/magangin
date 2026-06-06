<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LogbookPdfController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\LowonganController;

/*
| Web Routes
*/

use App\Http\Controllers\HomeController;
use App\Http\Controllers\InternshipController;

// Home / Landing Page
// Middleware 'student.only': non-student yang sudah login diarahkan ke panel mereka.
Route::get('/', [HomeController::class, 'index'])->middleware('student.only')->name('home');

// Halaman Daftar Perusahaan Mitra (publik)
Route::get('/perusahaan', [MitraController::class, 'index'])->middleware('student.only')->name('mitra.index');

// Halaman Daftar Lowongan (publik)
Route::get('/lowongan', [LowonganController::class, 'index'])->middleware('student.only')->name('lowongan.index');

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
    Route::get('/profile/settings', [ProfileController::class, 'settings'])->name('profile.settings');
    Route::put('/profile/settings/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/profile/logbooks/create', [ProfileController::class, 'createLogbook'])->name('profile.logbooks.create');
    Route::post('/profile/logbooks', [ProfileController::class, 'storeLogbook'])->name('profile.logbooks.store');
    Route::get('/profile/logbooks/{logbook}', [ProfileController::class, 'showLogbook'])->name('profile.logbooks.show');
    Route::put('/profile/logbooks/{logbook}', [ProfileController::class, 'updateLogbook'])->name('profile.logbooks.update');
    Route::delete('/profile/logbooks/{logbook}', [ProfileController::class, 'destroyLogbook'])->name('profile.logbooks.destroy');

    // Internship Routes
    Route::post('/vacancies/{vacancy}/apply', [InternshipController::class, 'apply'])->name('vacancies.apply');
});

// PDF Routes (semua role yang sudah login) 
Route::middleware('auth')->group(function () {
    Route::get('/logbooks/{logbook}/pdf', [LogbookPdfController::class, 'download'])
        ->name('logbooks.pdf');
});
