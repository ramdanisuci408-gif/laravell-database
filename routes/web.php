<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini adalah tempat di mana Anda dapat mendaftarkan semua rute web 
| untuk aplikasi Anda.
|
*/

// Jika membuka halaman utama (http://127.0.0.1:8000), otomatis diarahkan ke versi Query Builder
Route::get('/', function () {
    return redirect()->route('mahasiswa.qb.index');
});

// =========================================================================
// 1. RUTE UNTUK TEKNIK QUERY BUILDER
// =========================================================================
Route::prefix('mahasiswa/qb')->group(function () {
    // Tampilan Halaman & Daftar Data (Query Builder)
    Route::get('/', [MahasiswaController::class, 'indexQb'])->name('mahasiswa.qb.index');
    
    // Proses Simpan Data (Query Builder)
    Route::post('/store', [MahasiswaController::class, 'storeQb'])->name('mahasiswa.qb.store');
    
    // Proses Hapus Data (Query Builder)
    Route::get('/delete/{id}', [MahasiswaController::class, 'destroyQb'])->name('mahasiswa.qb.destroy');
});

// =========================================================================
// 2. RUTE UNTUK TEKNIK RAW SQL
// =========================================================================
Route::prefix('mahasiswa/raw')->group(function () {
    // Tampilan Halaman & Daftar Data (Raw SQL)
    Route::get('/', [MahasiswaController::class, 'indexRaw'])->name('mahasiswa.raw.index');
    
    // Proses Simpan Data (Raw SQL)
    Route::post('/store', [MahasiswaController::class, 'storeRaw'])->name('mahasiswa.raw.store');
    
    // Proses Hapus Data (Raw SQL)
    Route::get('/delete/{id}', [MahasiswaController::class, 'destroyRaw'])->name('mahasiswa.raw.destroy');
});