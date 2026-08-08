<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\PencarianController;
use App\Http\Controllers\NomorSuratController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ManajemenUserController;
use App\Http\Controllers\SampahController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('checklogin')
    ->name('dashboard');

Route::prefix('surat-masuk')->middleware('checklogin')->group(function () {
    Route::get('/', [SuratMasukController::class, 'index'])->name('surat-masuk.index');

    Route::get('/sampah', [SuratMasukController::class, 'trash'])->name('surat-masuk.trash');

    Route::get('/tambah', [SuratMasukController::class, 'create'])->name('surat-masuk.create');
    Route::post('/', [SuratMasukController::class, 'store'])->name('surat-masuk.store');

    Route::post('/restore/{id}', [SuratMasukController::class, 'restore'])->name('surat-masuk.restore');
    Route::delete('/hapus-permanen/{id}', [SuratMasukController::class, 'forceDelete'])->name('surat-masuk.forceDelete');

    Route::get('/{id}', [SuratMasukController::class, 'show'])->name('surat-masuk.show');
    Route::get('/{id}/edit', [SuratMasukController::class, 'edit'])->name('surat-masuk.edit');
    Route::put('/{id}', [SuratMasukController::class, 'update'])->name('surat-masuk.update');
    Route::delete('/{id}', [SuratMasukController::class, 'destroy'])->name('surat-masuk.destroy');
    Route::post('/{id}/arsipkan', [SuratMasukController::class, 'arsipkan'])->name('surat-masuk.arsipkan');
});

Route::prefix('surat-keluar')->middleware('checklogin')->group(function () {
    Route::get('/', [SuratKeluarController::class, 'index'])->name('surat-keluar.index');
    Route::get('/tambah', [SuratKeluarController::class, 'create'])->name('surat-keluar.create');
    Route::post('/', [SuratKeluarController::class, 'store'])->name('surat-keluar.store');
    Route::get('/{id}', [SuratKeluarController::class, 'show'])->name('surat-keluar.show');
    Route::get('/{id}/edit', [SuratKeluarController::class, 'edit'])->name('surat-keluar.edit');
    Route::put('/{id}', [SuratKeluarController::class, 'update'])->name('surat-keluar.update');
    Route::delete('/{id}', [SuratKeluarController::class, 'destroy'])->name('surat-keluar.destroy');
    Route::post('/{id}/arsipkan', [SuratKeluarController::class, 'arsipkan'])->name('surat-keluar.arsipkan');
});

Route::get('/pencarian', [PencarianController::class, 'index'])
    ->middleware('checklogin')
    ->name('pencarian.index');
    
    Route::get('/pencarian/detail/{tipe}/{id}', [PencarianController::class, 'detail'])
    ->middleware('checklogin')
    ->whereIn('tipe', ['masuk', 'keluar'])
    ->name('pencarian.detail');

Route::prefix('nomor-surat')->middleware('checklogin')->group(function () {
    Route::get('/', [NomorSuratController::class, 'index'])->name('nomor-surat.index');
    Route::get('/tambah', [NomorSuratController::class, 'create'])->name('nomor-surat.create');
    Route::post('/', [NomorSuratController::class, 'store'])->name('nomor-surat.store');
    Route::get('/{id}/edit', [NomorSuratController::class, 'edit'])->name('nomor-surat.edit');
    Route::put('/{id}', [NomorSuratController::class, 'update'])->name('nomor-surat.update');
    Route::delete('/{id}', [NomorSuratController::class, 'destroy'])->name('nomor-surat.destroy');
});

Route::get('/arsip', [ArsipController::class, 'index'])
    ->middleware('checklogin')
    ->name('arsip.index');

    Route::get('/file/{path}', function ($path) {
    $fullPath = str_replace('|', '/', $path);

    if (!\Illuminate\Support\Facades\Storage::disk('public')->exists($fullPath)) {
        abort(404, 'File tidak ditemukan.');
    }

    return \Illuminate\Support\Facades\Storage::disk('public')->response($fullPath);
})->where('path', '.*')->middleware('checklogin')->name('file.lihat');

Route::get('/laporan', [LaporanController::class, 'index'])
    ->middleware('checklogin')
    ->name('laporan.index');

    Route::prefix('profil')->middleware('checklogin')->group(function () {
    Route::get('/', [ProfilController::class, 'index'])->name('profil.index');
    Route::put('/', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/password', [ProfilController::class, 'updatePassword'])->name('profil.updatePassword');
});


    Route::prefix('manajemen-user')->middleware('checklogin')->group(function () {
    Route::get('/', [ManajemenUserController::class, 'index'])->name('manajemen-user.index');
    Route::get('/tambah', [ManajemenUserController::class, 'create'])->name('manajemen-user.create');
    Route::post('/', [ManajemenUserController::class, 'store'])->name('manajemen-user.store');
    Route::get('/{id}/edit', [ManajemenUserController::class, 'edit'])->name('manajemen-user.edit');
    Route::put('/{id}', [ManajemenUserController::class, 'update'])->name('manajemen-user.update');
    Route::delete('/{id}', [ManajemenUserController::class, 'destroy'])->name('manajemen-user.destroy');
});

Route::prefix('sampah')->middleware('checklogin')->group(function () {
    Route::get('/', [SampahController::class, 'index'])->name('sampah.index');
    Route::post('/restore/{tipe}/{id}', [SampahController::class, 'restore'])->name('sampah.restore');
    Route::delete('/hapus/{tipe}/{id}', [SampahController::class, 'forceDelete'])->name('sampah.forceDelete');
});