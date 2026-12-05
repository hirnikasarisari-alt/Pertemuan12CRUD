<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('mahasiswa');
});


// Halaman pengujian CSRF
Route::get('/csrf-test', function () {
    return view('csrf-test');
});

// Proses pengujian CSRF
Route::post('/csrf-test', function () {
    return 'Token CSRF berhasil diverifikasi oleh Laravel!';
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth');

    // Halaman khusus Admin
Route::get('/admin-dashboard', function () {
    return 'Selamat datang di halaman khusus Admin!';
})->middleware(['auth', 'role:admin']);

// Halaman khusus Mahasiswa
Route::get('/mahasiswa-dashboard', function () {
    return 'Selamat datang di halaman khusus Mahasiswa!';
})->middleware(['auth', 'role:mahasiswa']);