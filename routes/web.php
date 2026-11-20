<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ExaminationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CorrectionRequestController;
use App\Http\Controllers\AdminCorrectionRequestController;

// LOGIN
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'admin'
            ? redirect()->route('dashboard')
            : redirect()->route('patient.portal');
    }

    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])
    ->middleware('guest')
    ->name('login');

Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
    ->middleware('guest')
    ->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
    ->middleware(['guest', 'throttle:3,1'])
    ->name('password.email');

Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])
    ->middleware('guest')
    ->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    ->middleware(['guest', 'throttle:3,1'])
    ->name('password.update.reset');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.process');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/password/change', [AuthController::class, 'showChangePassword'])
        ->name('password.change');

    Route::put('/password/change', [AuthController::class, 'changePassword'])
        ->name('password.update');
});

// ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Data pasien
    Route::resource('patients', PatientController::class);

    // Data pemeriksaan
    Route::resource('examinations', ExaminationController::class);

    // Laporan
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/reports/pdf', [ReportController::class, 'pdf'])
        ->name('reports.pdf');

    Route::get('/reports/excel', [ReportController::class, 'excel'])
        ->name('reports.excel');

    // Permintaan koreksi admin
    Route::get('/admin-permintaan-koreksi', [AdminCorrectionRequestController::class, 'index'])
        ->name('admin.correction.index');

    Route::patch('/admin-permintaan-koreksi/{id}', [AdminCorrectionRequestController::class, 'update'])
        ->name('admin.correction.update');
});

// PASIEN
Route::middleware(['auth', 'role:pasien'])->group(function () {

    Route::get('/portal-pasien', [CorrectionRequestController::class, 'portal'])
        ->name('patient.portal');

    // Mengirim permintaan koreksi
    Route::post('/permintaan-koreksi', [CorrectionRequestController::class, 'store'])
        ->name('correction.request.store');
});