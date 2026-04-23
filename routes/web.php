<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect halaman utama langsung ke Dashboard 
// (Nanti akan otomatis dilempar ke halaman Login jika belum login)
Route::get('/', function () {
    return redirect('/dashboard');
});

/*
|--------------------------------------------------------------------------
| ROUTES AUTENTIKASI (GUEST / BELUM LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

/*
|--------------------------------------------------------------------------
| ROUTES SISTEM TERPROTEKSI (HARUS LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    
    // --- AUTENTIKASI ---
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // --- DASHBOARD UTAMA ---
    Route::get('/dashboard', [LayananController::class, 'dashboard'])->name('dashboard');

    // --- LAYANAN INTEGRASI ---
    Route::get('/layanan', [LayananController::class, 'index'])->name('layanan');
    Route::post('/layanan/store', [LayananController::class, 'store'])->name('layanan.store');
    Route::post('/layanan/update/{id}', [LayananController::class, 'update'])->name('layanan.update');
    Route::delete('/layanan/delete/{id}', [LayananController::class, 'destroy'])->name('layanan.delete');
    Route::post('/layanan/upload-berkas/{id}', [LayananController::class, 'uploadBerkas'])->name('layanan.upload_berkas');
    Route::post('/layanan/update-histori/{id}', [LayananController::class, 'updateHistoriInformasi'])->name('layanan.update_histori');

    // --- MASTER DATA WBP (SIPIRMAN) ---
    Route::get('/wbp', [LayananController::class, 'wbpIndex'])->name('wbp.index');
    Route::post('/wbp/store', [LayananController::class, 'wbpStore'])->name('wbp.store');
    Route::post('/wbp/update/{id}', [LayananController::class, 'wbpUpdate'])->name('wbp.update');
    Route::delete('/wbp/delete/{id}', [LayananController::class, 'wbpDelete'])->name('wbp.delete');

    // --- MASTER DATA PENJAMIN (SIPIRMAN) ---
    Route::get('/penjamin', [LayananController::class, 'penjaminIndex'])->name('penjamin.index');
    Route::post('/penjamin/store', [LayananController::class, 'penjaminStore'])->name('penjamin.store');
    Route::post('/penjamin/update/{id}', [LayananController::class, 'penjaminUpdate'])->name('penjamin.update');
    Route::delete('/penjamin/delete/{id}', [LayananController::class, 'penjaminDelete'])->name('penjamin.delete');

    // --- SETTING WHATSAPP ---
    Route::get('/setting-wa', [LayananController::class, 'settingWA'])->name('setting.wa');
    Route::post('/setting-wa/update', [LayananController::class, 'updateSettingWA'])->name('setting.wa.update');
    
    // --- PROFIL PETUGAS ---
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');
});