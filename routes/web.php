<?php

use App\Http\Controllers\AlatController;
use App\Http\Controllers\AuditTrailController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingCepatController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CariController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PengambilanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PenggunaController;
use App\Http\Middleware\KhususAdmin;
use App\Http\Middleware\PastikanAkunAktif;
use App\Http\Middleware\PerbaruiStatusTerlambat;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::middleware(['auth', PastikanAkunAktif::class, PerbaruiStatusTerlambat::class])->group(function () {
    Route::get('/cari', [CariController::class, 'index'])->name('cari');
    Route::resource('alat', AlatController::class)->except('show');
    Route::get('/booking-cepat', [BookingCepatController::class, 'create'])->name('booking-cepat.create');
    Route::post('/booking-cepat', [BookingCepatController::class, 'store'])->name('booking-cepat.store');
    Route::resource('booking', BookingController::class)->only(['index', 'show', 'destroy']);
    Route::get('/pengambilan', [PengambilanController::class, 'index'])->name('pengambilan.index');
    Route::patch('/pengambilan/{booking}', [PengambilanController::class, 'konfirmasi'])->name('pengambilan.konfirmasi');
    Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
    Route::get('/pengembalian/{booking}', [PengembalianController::class, 'proses'])->name('pengembalian.proses');
    Route::patch('/pengembalian/{booking}', [PengembalianController::class, 'simpan'])->name('pengembalian.simpan');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(KhususAdmin::class)->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('keuangan', KeuanganController::class)
            ->except('show')
            ->parameters(['keuangan' => 'transaksi']);
        Route::get('/budget', [BudgetController::class, 'index'])->name('budget.index');
        Route::put('/budget', [BudgetController::class, 'simpan'])->name('budget.simpan');
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/{jenis}/unduh', [LaporanController::class, 'unduh'])->name('laporan.unduh');
        Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');
        Route::get('/feedback/create', [FeedbackController::class, 'create'])->name('feedback.create');
        Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
        Route::get('/feedback/{feedback}', [FeedbackController::class, 'balas'])->name('feedback.balas');
        Route::patch('/feedback/{feedback}', [FeedbackController::class, 'simpanBalasan'])->name('feedback.simpan-balasan');
        Route::delete('/feedback/{feedback}', [FeedbackController::class, 'destroy'])->name('feedback.destroy');
        Route::resource('pengguna', PenggunaController::class)->except('show');
        Route::get('/audit-trail', [AuditTrailController::class, 'index'])->name('audit-trail.index');
    });
});
