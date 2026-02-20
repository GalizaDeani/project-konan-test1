<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController; // Panggil Controller Baru
use App\Http\Controllers\Admin\KelolaPenggunaController;
use App\Http\Controllers\Admin\PenandatanganController; // <-- TAMBAHAN: Import Controller Penandatangan

// Pindahkan pemanggilan Controller Forgot Password ke atas
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;

// 1. HALAMAN DEPAN
Route::get('/', function () {
    return view('welcome');
});

// 2. AUTHENTICATION (Sudah Rapi Pakai Controller)
Route::controller(AuthController::class)->group(function () {

    // Login
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login');
    
    // Register
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register');
    
    // Logout
    Route::post('/logout', 'logout')->name('logout');
});


/*
|--------------------------------------------------------------------------
| FORGOT PASSWORD
|--------------------------------------------------------------------------
*/

// halaman input email reset password
Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

// submit email reset
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

// halaman reset password dari email
Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

// submit password baru
Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->name('password.update');


/*
|--------------------------------------------------------------------------
| AREA MEMBER (Harus Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // ==========================================
    // KHUSUS ADMIN
    // ==========================================
    Route::middleware(['is_admin'])->group(function () {
        
        // 1. Kelola Pengguna
        Route::controller(KelolaPenggunaController::class)->group(function () {
            Route::get('/kelola-pengguna', 'index')->name('kelola-pengguna');
            Route::post('/kelola-pengguna', 'store')->name('kelola-pengguna.store');
            Route::put('/kelola-pengguna/{id}', 'update')->name('kelola-pengguna.update');
            Route::delete('/kelola-pengguna/{id}', 'destroy')->name('kelola-pengguna.destroy');
        });

        // 2. Kelola Penandatangan (TAMBAHAN BARU)
        // Pakai Route::resource agar otomatis membuat rute index, create, store, edit, update, destroy
        Route::resource('penandatangan', PenandatanganController::class);

    });

});