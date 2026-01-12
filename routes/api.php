<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\NilaiSiswaController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Semua route API.
| Route yang membutuhkan autentikasi JWT
| menggunakan middleware 'auth:api'
|--------------------------------------------------------------------------
*/

// =======================
// AUTHENTICATION (PUBLIC)
// =======================

// Register user baru
Route::post('/register', [AuthController::class, 'register']);

// Login user
Route::post('/login', [AuthController::class, 'login']);


// =======================
// PROTECTED ROUTES (JWT)
// =======================
Route::middleware('auth:api')->group(function () {

    // =======================
    // AUTH
    // =======================

    // Data user login
    Route::get('/me', [AuthController::class, 'me']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);


    // =======================
    // SISWA CRUD
    // =======================

    Route::get('/siswas', [SiswaController::class, 'index']);
    Route::get('/siswas/{id}', [SiswaController::class, 'show']);
    Route::post('/siswas', [SiswaController::class, 'store']);
    Route::put('/siswas/{id}', [SiswaController::class, 'update']);
    Route::delete('/siswas/{id}', [SiswaController::class, 'destroy']);


    // =======================
    // ABSENSI CRUD
    // =======================

    Route::get('/absensi', [AbsensiController::class, 'index']);
    Route::get('/absensi/{id}', [AbsensiController::class, 'show']);
    Route::post('/absensi', [AbsensiController::class, 'store']);
    Route::put('/absensi/{id}', [AbsensiController::class, 'update']);
    Route::delete('/absensi/{id}', [AbsensiController::class, 'destroy']);


    // =======================
    // NILAI SISWA CRUD
    // =======================

    Route::get('/nilai', [NilaiSiswaController::class, 'index']);
    Route::get('/nilai/{id}', [NilaiSiswaController::class, 'show']);
    Route::post('/nilai', [NilaiSiswaController::class, 'store']);
    Route::put('/nilai/{id}', [NilaiSiswaController::class, 'update']);
    Route::delete('/nilai/{id}', [NilaiSiswaController::class, 'destroy']);
});
