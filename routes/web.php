<?php

use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VerificationController as AdminVerificationController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingDocumentController;
use App\Http\Controllers\FacilityController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| RuangTI — Routing Aplikasi (Auth, Mahasiswa, Admin Prodi, & Surat PDF)
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('login'));

// FR-01: Registrasi & Login (hanya untuk tamu / belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/register-prodi', [AuthController::class, 'showRegisterProdi'])->name('register-prodi');
    Route::post('/register-prodi', [AuthController::class, 'registerProdi']);
});

// Route umum untuk pengguna yang sudah login (Logout & Unduh Surat PDF terotorisasi)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/bookings/{booking}/surat', [BookingDocumentController::class, 'download'])
        ->name('bookings.surat');
});

// FR-02, FR-04, FR-05, FR-06, FR-07, FR-08, FR-09: Area Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/facilities', [FacilityController::class, 'index'])->name('facilities.index');
    Route::get('/facilities/{facility}', [FacilityController::class, 'show'])->name('facilities.show');
    Route::get('/ketersediaan', [FacilityController::class, 'availability'])->name('availability');

    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])
        ->name('bookings.cancel');
    Route::resource('bookings', BookingController::class)->except('show');
});

// FR-02, FR-03, FR-10, FR-11, FR-12: Area Admin Prodi
Route::middleware(['auth', 'role:admin_prodi'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.facilities.index'))->name('dashboard');

    Route::patch('/facilities/{facility}/status', [AdminFacilityController::class, 'toggleStatus'])
        ->name('facilities.toggle-status');
    Route::resource('facilities', AdminFacilityController::class)->except('show');

    Route::resource('users', AdminUserController::class)->except('show');

    Route::get('/bookings', [AdminVerificationController::class, 'index'])->name('bookings.index');
    Route::post('/bookings/{booking}/approve', [AdminVerificationController::class, 'approve'])->name('bookings.approve');
    Route::post('/bookings/{booking}/reject', [AdminVerificationController::class, 'reject'])->name('bookings.reject');
    Route::patch('/bookings/{booking}/complete', [AdminVerificationController::class, 'complete'])->name('bookings.complete');
});
