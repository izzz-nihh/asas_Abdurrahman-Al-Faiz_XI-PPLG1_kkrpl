<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\DataDiriController;

Route::get('/', function () {
    return redirect('/login');
});

// Belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('proses_login');
});

// Sudah login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('portofolio.dashboard');
    })->name('dashboard');

    Route::get('/data-guru', [GuruController::class, 'index'])->name('data-guru');

    Route::get('/tentang-pembuat', [DataDiriController::class, 'tentang'])->name('tentang');
    Route::get('/dataDiri/edit/{id}', [DataDiriController::class, 'edit'])->name('dataDiri.edit');
    Route::put('/dataDiri/update/{dataDiri}', [DataDiriController::class, 'update'])->name('dataDiri.update');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});