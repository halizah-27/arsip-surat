<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Auth\ForgotPasswordController;

// Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('landing');

// Auth
Auth::routes(['register' => false]);

// ==========================
// PROTECTED ROUTES
// ==========================
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ==========================
    // SURAT
    // ==========================
    Route::resource('surats', SuratController::class);

    Route::get('surats/{surat}/preview', [SuratController::class, 'preview'])
        ->name('surats.preview');

    Route::get('surats/{surat}/download-pdf', [SuratController::class, 'downloadPdf'])
        ->name('surats.download-pdf');

    Route::get('surats/preview-dokumen/{dokumen}', [SuratController::class, 'previewDokumen'])
        ->name('surats.preview-dokumen');

    Route::get('surats/{surat}/dokumen-all', [SuratController::class, 'previewSemuaDokumen'])
        ->name('surats.preview-dokumen-all');

    Route::get('surats/{surat}/cetak-pdf', [SuratController::class, 'cetakPdf'])
        ->name('surats.cetak.pdf');

    Route::delete('dokumen/{dokumen}', [SuratController::class, 'deleteDokumen'])
        ->name('surats.delete-dokumen');

    // ==========================
    // USER PROFILE (SEMUA USER LOGIN)
    // ==========================
    Route::get('/users/{user}/profile', [UserController::class, 'profile'])
        ->name('users.profile');

    Route::put('/users/{user}/update-photo', [UserController::class, 'updatePhoto'])
        ->name('users.update-photo');

    // ==========================
    // USER LIST (ADMIN & SDM BOLEH LIHAT)
    // ==========================
    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');

    // ==========================
    // USER MANAGEMENT (ADMIN ONLY)
    // ==========================
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});

// ==========================
// REDIRECT
// ==========================
Route::get('/home', function () {
    return redirect()->route('dashboard');
});

// ==========================
// FORGOT PASSWORD
// ==========================
Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])
    ->name('password.request');

Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->name('password.email');

// ==========================
// LAPORAN
// ==========================
Route::get('laporans', [LaporanController::class, 'index'])->name('laporans.index');
    Route::get('laporans/print', [LaporanController::class, 'print'])->name('laporans.print');
    Route::post('laporans/generate', [LaporanController::class, 'generate'])->name('laporans.generate');