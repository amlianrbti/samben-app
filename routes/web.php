<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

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

Route::middleware(['auth', 'role:pencari'])->prefix('pencari')->name('pencari.')->group(function () {
    Route::get('/feed', fn () => 'Halaman feed pencari kerja')->name('feed');
});

Route::middleware(['auth', 'role:pemilik'])->prefix('pemilik')->name('pemilik.')->group(function () {
    Route::get('/dashboard', fn () => 'Dashboard pemilik usaha')->name('dashboard');
});
