<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MahasiswaController;
use App\Http\Controllers\Api\MatakuliahController;
use App\Http\Controllers\Api\ProgramStudiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Cek status API
Route::get('/status', function () {
    return response()->json([
        'sukses' => true,
        'pesan' => 'API Pemweb II aktif',
        'waktu' => now()->toIso8601String(),
    ]);
});

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/

// Register
Route::post('/auth/register', [AuthController::class, 'register']);

// Login dengan throttle maksimal 5 percobaan per menit
Route::post('/auth/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // Profil
    Route::get('/auth/profil', [AuthController::class, 'profil']);

    // Ubah password
    Route::put('/auth/password', [AuthController::class, 'ubahPassword']);

    // Logout token saat ini
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Logout semua token
    Route::post('/auth/logout-semua', [AuthController::class, 'logoutSemua']);

    /*
    |--------------------------------------------------------------------------
    | Mahasiswa - membutuhkan login
    |--------------------------------------------------------------------------
    */

    // Membaca data mahasiswa
    Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
    Route::get('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'show']);

    /*
    |--------------------------------------------------------------------------
    | Mahasiswa - membutuhkan ability mahasiswa:tulis
    |--------------------------------------------------------------------------
    */

    Route::middleware('ability:mahasiswa:tulis')->group(function () {
    Route::post('/mahasiswa', [MahasiswaController::class, 'store']);
    Route::put('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'update']);
    Route::patch('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'update']);
});

Route::delete('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy'])
    ->middleware('peran.admin');
});

/*
|--------------------------------------------------------------------------
| Matakuliah
|--------------------------------------------------------------------------
*/

Route::apiResource('matakuliah', MatakuliahController::class);

/*
|--------------------------------------------------------------------------
| Program Studi
|--------------------------------------------------------------------------
*/

Route::get(
    '/program-studi/{programStudi}/mahasiswa',
    [ProgramStudiController::class, 'mahasiswa']
);