<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MahasiswaController;

// Route pencarian mahasiswa (SQL Injection)
Route::get('mahasiswa/cari', [MahasiswaController::class, 'search']);

// Route CRUD mahasiswa
Route::apiResource('mahasiswa', MahasiswaController::class);