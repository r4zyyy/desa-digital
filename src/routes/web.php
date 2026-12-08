<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PermohonanController;
use App\Http\Controllers\PersyaratanController;
use App\Http\Controllers\VerifikasiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuratController;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/permohonan/{permohonan}', [PermohonanController::class, 'show'])
        ->whereNumber('permohonan')
        ->name('permohonan.show');

    Route::get('/berkas/{berkas}', [BerkasController::class, 'show'])
        ->whereNumber('berkas')
        ->name('berkas.show');

    Route::middleware('role:warga')->group(function () {
        Route::resource('permohonan', PermohonanController::class)
            ->parameters(['permohonan' => 'permohonan'])
            ->except('show');

        Route::post('/permohonan/{permohonan}/berkas', [BerkasController::class, 'store'])
            ->name('berkas.store');
        Route::post('/permohonan/{permohonan}/ajukan', [PermohonanController::class, 'ajukan'])
            ->name('permohonan.ajukan');
    });
    Route::get('/permohonan/{permohonan}/pdf', [SuratController::class, 'download'])
            ->whereNumber('permohonan')
            ->name('surat.pdf');

    Route::middleware('role:petugas')->prefix('petugas')->name('petugas.')->group(function () {
        Route::resource('layanan', LayananController::class)
            ->parameters(['layanan' => 'layanan'])
            ->except('show');

        Route::resource('layanan.persyaratan', PersyaratanController::class)
            ->parameters(['layanan' => 'layanan', 'persyaratan' => 'persyaratan'])
            ->shallow()
            ->except('show');

        Route::get('/permohonan', [VerifikasiController::class, 'index'])
            ->name('permohonan.index');
        Route::post('/permohonan/{permohonan}/verifikasi', [VerifikasiController::class, 'store'])
            ->whereNumber('permohonan')
            ->name('verifikasi');
    });
});