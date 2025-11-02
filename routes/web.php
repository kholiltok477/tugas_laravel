<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', [App\Http\Controllers\BerandaController::class, 'index'])->name('beranda');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'is_admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });
});

Route::get('/datadiri', [App\Http\Controllers\DataDiriController::class, 'index'])->name('datadiri');
Route::resource('aktivitas', App\Http\Controllers\AktivitasController::class);
Route::get('/kontak', [App\Http\Controllers\KontakController::class, 'index'])->name('kontak');
Route::post('/kontak/kirim', [App\Http\Controllers\KontakController::class, 'kirim'])->name('kontak.kirim');
