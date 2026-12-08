<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\KaprodiController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\StafController;
use Illuminate\Support\Facades\Route;

// Halaman pertama saat membuka "/" langsung menampilkan Landing Page dinamis
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/landing', [PublicController::class, 'index'])->name('landing');

// Rute Login & Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    // Rute Aman Penampil Berkas (Mengatasi Error 403 / 404 Storage)
    Route::get('/kaprodi/berkas/{filename}', [KaprodiController::class, 'showBerkas'])
        ->name('kaprodi.berkas');
});

// ==================== DOSEN (DTPR) ====================
Route::middleware(['auth', 'role:dosen'])->group(function () {
    Route::get('/dosen/dashboard', [DosenController::class, 'dashboard'])->name('dosen.dashboard');
    Route::post('/dosen/pengajuan', [DosenController::class, 'store'])->name('dosen.pengajuan.store');
});

// ==================== KAPRODI ====================
Route::middleware(['auth', 'role:kaprodi'])->group(function () {
    // Pengajuan Prodi
    Route::get('/kaprodi/dashboard', [KaprodiController::class, 'dashboard'])->name('kaprodi.dashboard');
    Route::post('/kaprodi/pengajuan', [KaprodiController::class, 'store'])->name('kaprodi.pengajuan.store');
    Route::put('/kaprodi/pengajuan/{submission}', [KaprodiController::class, 'update'])->name('kaprodi.pengajuan.update');
    Route::delete('/kaprodi/pengajuan/{submission}', [KaprodiController::class, 'destroy'])->name('kaprodi.pengajuan.destroy');

    // Kelola & Periksa Dosen
    Route::post('/kaprodi/dosen', [KaprodiController::class, 'storeDosenSubmission'])->name('kaprodi.dosen.store');
    Route::put('/kaprodi/dosen/{submission}', [KaprodiController::class, 'updateDosenSubmission'])->name('kaprodi.dosen.update');

    // Kelola & Periksa Mahasiswa
    Route::post('/kaprodi/mahasiswa', [KaprodiController::class, 'storeMahasiswa'])->name('kaprodi.mahasiswa.store');
    Route::put('/kaprodi/mahasiswa/pengajuan/{submission}', [KaprodiController::class, 'updateStudentSubmission'])->name('kaprodi.mahasiswa.pengajuan.update');
    Route::put('/kaprodi/mahasiswa/{mahasiswa}', [KaprodiController::class, 'updateMahasiswa'])->name('kaprodi.mahasiswa.update');

    // Kelola Akun Staf Pemantau
    Route::post('/kaprodi/staf', [KaprodiController::class, 'storeStafUser'])->name('kaprodi.staf.store');
    Route::put('/kaprodi/staf/{staf}', [KaprodiController::class, 'updateStafUser'])->name('kaprodi.staf.update');
});

// ==================== STAF / TENDIK ====================
Route::middleware(['auth', 'role:staf,superadmin'])->group(function () {
    Route::get('/staf/dashboard', [StafController::class, 'dashboard'])->name('staf.dashboard');
    Route::post('/staf/verifikasi', [StafController::class, 'verifySubmission'])->name('staf.verifikasi.store');

    Route::post('/staf/jabatan', [StafController::class, 'storeAssignment'])->name('staf.jabatan.store');
    Route::put('/staf/jabatan/{assignment}', [StafController::class, 'updateAssignment'])->name('staf.jabatan.update');
    Route::delete('/staf/jabatan/{assignment}', [StafController::class, 'destroyAssignment'])->name('staf.jabatan.destroy');

    Route::post('/staf/mahasiswa', [StafController::class, 'storeMahasiswa'])->name('staf.mahasiswa.store');
    Route::put('/staf/mahasiswa/{mahasiswa}', [StafController::class, 'updateMahasiswa'])->name('staf.mahasiswa.update');
    Route::delete('/staf/mahasiswa/{mahasiswa}', [StafController::class, 'destroyMahasiswa'])->name('staf.mahasiswa.destroy');

    // Staf Superadmin: Kelola Prodi & Akun Kaprodi
    Route::post('/staf/prodi', [StafController::class, 'storeProdi'])->name('staf.prodi.store');
    Route::get('/staf/export-dokumen', [StafController::class, 'exportDocument'])->name('staf.export.doc');
    Route::post('/staf/kaprodi', [StafController::class, 'storeKaprodi'])->name('staf.kaprodi.store');
    Route::put('/staf/kaprodi/{kaprodi}', [StafController::class, 'updateKaprodi'])->name('staf.kaprodi.update');
});
