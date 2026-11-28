<?php

use App\Http\Controllers\Api\MahasiswaController;
use App\Http\Controllers\Api\MatakuliahController;
use App\Http\Controllers\Api\ProgramStudiController;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Http\Middleware\CheckAbilities;

Route::get('/status', function () {
    return response()->json([
        'sukses' => true,
        'pesan' => 'API Pemweb II aktif',
        'waktu' => now()->toIso8601String(),
    ]);
});

Route::name('api.')->middleware('auth:sanctum')->group(function () {

    Route::apiResource('mahasiswa', MahasiswaController::class)
        ->only(['index', 'show']);

    Route::apiResource('matakuliah', MatakuliahController::class)
        ->only(['index', 'show']);

    Route::get(
        '/program-studi/{programStudi}/mahasiswa',
        [ProgramStudiController::class, 'mahasiswa']
    );

    Route::middleware(CheckAbilities::class . ':mahasiswa:tulis')
        ->group(function () {
            Route::apiResource('mahasiswa', MahasiswaController::class)
                ->only(['store', 'update', 'destroy']);
        });

    Route::middleware(CheckAbilities::class . ':matakuliah:tulis')
        ->group(function () {
            Route::apiResource('matakuliah', MatakuliahController::class)
                ->only(['store', 'update', 'destroy']);
        });
});