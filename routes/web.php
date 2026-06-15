<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TanahController;
use App\Http\Controllers\BangunanController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BarangController;

// ============================
// DEFAULT REDIRECT KE LOGIN
// ============================
Route::get('/', function () {
    return redirect()->route('login');
});

// ============================
// AUTH (LOGIN & REGISTER) UNTUK GUEST
// ============================
Route::middleware('guest')->group(function () {

    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.post');
});

// ============================
// DASHBOARD HANYA UNTUK USER LOGIN
// ============================
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// ============================
// CRUD ASEST – HANYA LOGIN
// ============================
Route::middleware('auth')->group(function () {

    Route::resource('tanah', TanahController::class);
    Route::resource('bangunan', BangunanController::class);
    Route::resource('ruangan', RuanganController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('barang', BarangController::class);
});

// ============================
// LOGOUT
// ============================
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
