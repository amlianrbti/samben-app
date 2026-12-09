<?php

use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\ApplicantDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\OwnerJobController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/lowongan/{job}', [JobController::class, 'show'])->name('jobs.show');
Route::get('/bantuan', [HelpController::class, 'index'])->name('help');

Route::middleware('guest')->group(function () {
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:5,1');
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::view('/lupa-kata-sandi', 'auth.forgot')->name('password.help');
});

Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('profil')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'edit'])->name('edit');
    Route::patch('/', [ProfileController::class, 'update'])->name('update');
    Route::put('/kata-sandi', [ProfileController::class, 'updatePassword'])->name('password');
    Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');

    Route::middleware('role:pemilik')->patch('/usaha/{business?}', [ProfileController::class, 'saveBusiness'])->name('business');
    Route::middleware('role:pencari')->group(function () {
        Route::post('/riwayat', [ProfileController::class, 'storeHistory'])->name('history.store');
        Route::delete('/riwayat/{history}', [ProfileController::class, 'destroyHistory'])->name('history.destroy');
    });
});

Route::post('/lowongan/{job}/lamar', [JobController::class, 'apply'])->middleware(['auth', 'role:pencari'])->name('jobs.apply');
Route::post('/lowongan/{job}/lapor', [JobController::class, 'report'])->middleware(['auth', 'role:pencari'])->name('jobs.report');

Route::middleware(['auth', 'role:pencari'])
    ->prefix('pencari')
    ->name('pencari.')
    ->group(function () {

        // Dashboard khusus pencari kerja
        Route::get('/dashboard', [ApplicantDashboardController::class, 'index'])
            ->name('dashboard');

        // Feed lama diarahkan ke dashboard pencari
        Route::get('/feed', function () {
            return redirect()->route('pencari.dashboard');
        })->name('feed');

        // Daftar lamaran
        Route::get('/lamaran', [JobController::class, 'mine'])
            ->name('applications');
    });

Route::middleware(['auth', 'role:pemilik'])->prefix('pemilik')->name('pemilik.')->group(function () {
    Route::get('/dashboard', [OwnerJobController::class, 'index'])->name('dashboard');
    Route::get('/lowongan/baru', [OwnerJobController::class, 'create'])->name('jobs.create');
    Route::post('/lowongan', [OwnerJobController::class, 'store'])->name('jobs.store');
    Route::patch('/lowongan/{job}/terisi', [OwnerJobController::class, 'markFilled'])->name('jobs.filled');
    Route::patch('/lowongan/{job}/perpanjang', [OwnerJobController::class, 'extend'])->name('jobs.extend');
    Route::get('/lowongan/{job}/pelamar', [ApplicantController::class, 'index'])->name('applicants');
    Route::patch('/lamaran/{application}', [ApplicantController::class, 'update'])->name('applications.update');
    Route::get('/lamaran/{application}/wa', [ApplicantController::class, 'whatsapp'])->name('applications.wa');
});
