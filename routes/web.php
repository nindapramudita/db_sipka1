<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EdukasiController;

// Halaman welcome
Route::get('/', function () {
    return view('welcome');
});

// ---- LOGIN ----
Route::get('backend/login', [LoginController::class, 'loginBackend'])->name('backend.login');
Route::post('backend/login', [LoginController::class, 'authenticateBackend'])->name('backend.login.process');
Route::post('backend/logout', [LoginController::class, 'logoutBackend'])->name('backend.logout');

// ---- HALAMAN YANG HARUS LOGIN ----
Route::middleware(['auth'])->group(function () {

    // Beranda
    Route::get('backend/beranda', [BerandaController::class, 'berandaBackend'])->name('backend.beranda');

    // Laporan CRUD
    Route::resource('backend/laporan', LaporanController::class, ['as' => 'backend']);

    // User CRUD
    Route::resource('backend/user', UserController::class, ['as' => 'backend']);

    Route::get('/backend/edukasi', function() {
    return view('backend.edukasi'); // nanti bisa bikin file blade kosong
})->name('backend.edukasi.index');
// route cepat untuk ubah status
// route untuk ubah status cepat (dipanggil dari tabel)


    Route::get('/backend/profile', [App\Http\Controllers\ProfileController::class, 'index'])
        ->name('backend.profile');

    Route::post('/backend/profile/update', [App\Http\Controllers\ProfileController::class, 'update'])
        ->name('backend.profile.update');


    Route::get('/backend/edukasi', [EdukasiController::class, 'index'])
        ->name('backend.edukasi.index')
        ->middleware('auth'); // sesuaikan middleware jika perlu



Route::prefix('backend')->middleware('auth')->group(function () {
    // ... routes lain

    Route::get('edukasi', [EdukasiController::class, 'index'])->name('backend.edukasi.index');
    Route::get('edukasi/create', [EdukasiController::class, 'create'])->name('backend.edukasi.create');
    Route::post('edukasi', [EdukasiController::class, 'store'])->name('backend.edukasi.store');
    Route::get('edukasi/{id}', [EdukasiController::class, 'show'])->name('backend.edukasi.show');
    Route::get('edukasi/{id}/edit', [EdukasiController::class, 'edit'])->name('backend.edukasi.edit');
    Route::put('edukasi/{id}', [EdukasiController::class, 'update'])->name('backend.edukasi.update');
    Route::delete('edukasi/{id}', [EdukasiController::class, 'destroy'])->name('backend.edukasi.destroy');
});

});
