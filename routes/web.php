<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Pasien\PoliController;
use App\Http\Controllers\Pasien\RiwayatPendaftaranController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\Admin\ObatController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Dokter\JadwalPeriksaController;
use App\Http\Controllers\Dokter\PeriksaPasienController;
use App\Http\Controllers\Dokter\RiwayatPasienController;
use App\Http\Controllers\Admin\AdminPoliController;
use Illuminate\Support\Facades\Route;

// UMUM

Route::get('/', function () {
    return view('welcome');
});

// AUTH

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);

Route::post('/register', [AuthController::class, 'register'])
    ->name('register');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');
// PROFILE - SEMUA ROLE
Route::middleware(['auth'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');
});

// ADMIN

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::resource('polis', AdminPoliController::class);
    Route::resource('dokter', DokterController::class);
    Route::resource('pasien', PasienController::class);
    Route::resource('obat', ObatController::class);
    // EXPORT DATA DOKTER
    Route::get('/export/dokter/excel', [ExportController::class, 'dokterExcel'])
        ->name('admin.export.dokter.excel');

    Route::get('/export/dokter/pdf', [ExportController::class, 'dokterPdf'])
        ->name('admin.export.dokter.pdf');

    // EXPORT DATA PASIEN
    Route::get('/export/pasien/excel', [ExportController::class, 'pasienExcel'])
        ->name('admin.export.pasien.excel');

    Route::get('/export/pasien/pdf', [ExportController::class, 'pasienPdf'])
        ->name('admin.export.pasien.pdf');

    // EXPORT DATA OBAT
    Route::get('/export/obat/excel', [ExportController::class, 'obatExcel'])
        ->name('admin.export.obat.excel');

    Route::get('/export/obat/pdf', [ExportController::class, 'obatPdf'])
        ->name('admin.export.obat.pdf');
    });
// DOKTER

Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->group(function () {
    Route::get('/dashboard', function () {
        return view('dokter.dashboard');
    })->name('dokter.dashboard');

    Route::resource('jadwal-periksa', JadwalPeriksaController::class);

    Route::get('/periksa-pasien', [PeriksaPasienController::class, 'index'])->name('periksa-pasien.index');
    Route::post('/periksa-pasien', [PeriksaPasienController::class, 'store'])->name('periksa-pasien.store');
    Route::get('/periksa-pasien/{id}', [PeriksaPasienController::class, 'create'])->name('periksa-pasien.create');

    Route::get('/riwayat-pasien', [RiwayatPasienController::class, 'index'])->name('riwayat-pasien.index');
    Route::get('/riwayat-pasien/{id}', [RiwayatPasienController::class, 'show'])->name('riwayat-pasien.show');
});

// PASIEN

Route::middleware(['auth', 'role:pasien'])
    ->prefix('pasien')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('pasien.dashboard');
        })->name('pasien.dashboard');

        Route::get('/daftar', [PoliController::class, 'get'])
            ->name('pasien.daftar');

        Route::post('/daftar', [PoliController::class, 'submit'])
            ->name('pasien.daftar.submit');

        // Riwayat Pendaftaran Poli
        Route::get('/riwayat', [RiwayatPendaftaranController::class, 'index'])
            ->name('pasien.riwayat.index');

        // Detail Pemeriksaan
        Route::get('/riwayat/{id}', [RiwayatPendaftaranController::class, 'show'])
            ->name('pasien.riwayat.show');
    });