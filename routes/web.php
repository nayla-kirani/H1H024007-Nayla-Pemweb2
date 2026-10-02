<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
    ->name('mahasiswa.index');

Route::get('/mahasiswa/top', [MahasiswaController::class, 'top'])
    ->name('mahasiswa.top');

Route::get('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'show'])
    ->name('mahasiswa.show');