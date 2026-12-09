<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\PeriodController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\WorkController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/karya', [WorkController::class, 'index'])->name('works.index');
    Route::get('/karya/tambah', [WorkController::class, 'create'])->name('works.create');
    Route::post('/karya', [WorkController::class, 'store'])->name('works.store');
    Route::delete('/karya/{work}', [WorkController::class, 'destroy'])->name('works.destroy');

    Route::patch('/karya/{work}/status', [WorkController::class, 'updateStatus'])
        ->middleware('pengurus')
        ->name('works.status');

    Route::get('/portofolio/{student}', [PortfolioController::class, 'show'])->name('portfolio.show');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])
        ->middleware('throttle:6,1')
        ->name('profile.password');

    Route::middleware('pengurus')->group(function () {
        Route::get('/mahasiswa', [StudentController::class, 'index'])->name('students.index');
        Route::post('/mahasiswa', [StudentController::class, 'store'])->name('students.store');
        Route::patch('/mahasiswa/{student}', [StudentController::class, 'update'])->name('students.update');

        Route::get('/periode', [PeriodController::class, 'index'])->name('periods.index');
        Route::post('/periode', [PeriodController::class, 'store'])->name('periods.store');
        Route::patch('/periode/{period}/aktifkan', [PeriodController::class, 'activate'])->name('periods.activate');

        Route::get('/rekap/export', ExportController::class)->name('export.works');
    });
});
