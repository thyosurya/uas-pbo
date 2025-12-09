<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\MahasiswaLoginController;
//controller dashboard 
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\MahasiswaDashboardController;
use App\Http\Controllers\AdminPrestasiController;
use App\Http\Controllers\AdminMahasiswaController;
use App\Models\Admin;

Route::get('/', function () {
    return view('welcome');
});

// --- RUTE ADMIN ---
Route::prefix('admin')->name('admin.')->group(function () {
    // Rute untuk menampilkan form login (hanya untuk tamu/guest)
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])
         ->middleware('guest:admin') // Hanya bisa diakses jika BELUM login sbg admin
         ->name('login');
    // Rute untuk memproses login
    Route::post('/login', [AdminLoginController::class, 'login'])
         ->middleware('guest:admin');
    // Rute untuk logout
    Route::post('/logout', [AdminLoginController::class, 'logout'])
         ->middleware('auth:admin') // Hanya bisa diakses JIKA SUDAH login sbg admin
         ->name('logout');
    
    // Rute Dashboard Admin (TERPROTEKSI)
    Route::middleware('auth:admin')->group(function () { // <-- MIDDLEWARE PENTING!
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/mahasiswa', [AdminDashboardController::class, 'mahasiswa'])->name('mahasiswa');
        Route::get('/laporan', [AdminDashboardController::class, 'laporan'])->name('laporan');
    // Mahasiswa CRUD
    Route::post('/mahasiswa', [AdminMahasiswaController::class, 'store'])->name('mahasiswa.store');
    Route::put('/mahasiswa/{mahasiswa}', [AdminMahasiswaController::class, 'update'])->name('mahasiswa.update');
    Route::delete('/mahasiswa/{mahasiswa}', [AdminMahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');
    Route::get('/prestasi', [AdminDashboardController::class, 'prestasi'])->name('prestasi');
    // Prestasi CRUD
    Route::post('/prestasi', [AdminPrestasiController::class, 'store'])->name('prestasi.store');
    Route::put('/prestasi/{prestasi}', [AdminPrestasiController::class, 'update'])->name('prestasi.update');
    Route::delete('/prestasi/{prestasi}', [AdminPrestasiController::class, 'destroy'])->name('prestasi.destroy');
        // ...rute admin lainnya...
    });
});


    // --- RUTE MAHASISWA ---
Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    // Rute untuk menampilkan form login (hanya untuk tamu/guest)
    Route::get('/login', [MahasiswaLoginController::class, 'showLoginForm'])
        ->middleware('guest:mahasiswa') // Hanya bisa diakses jika BELUM login sbg mhs
        ->name('login');
    // Rute untuk memproses login
    Route::post('/login', [MahasiswaLoginController::class, 'login'])
        ->middleware('guest:mahasiswa');
    // Rute untuk logout
    Route::post('/logout', [MahasiswaLoginController::class, 'logout'])
        ->middleware('auth:mahasiswa') // Hanya bisa diakses JIKA SUDAH login sbg mhs
        ->name('logout');

    // Rute Dashboard Mahasiswa (TERPROTEKSI)
    Route::middleware('auth:mahasiswa')->group(function () { // <-- MIDDLEWARE PENTING!
        Route::get('/dashboard', [MahasiswaDashboardController::class, 'index'])->name('dashboard');
        Route::get('/prestasi', [MahasiswaDashboardController::class, 'prestasi'])->name('prestasi');
        Route::get('/rekap', [MahasiswaDashboardController::class, 'rekap'])->name('rekap');
        // ...rute mahasiswa lainnya...
    
    });
    
});

Route::get('/login', function(){
    return redirect()->route('admin.login');
    ;
})->name('login');


