<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (login, register, dll)
|--------------------------------------------------------------------------
*/
Auth::routes();

/*
|--------------------------------------------------------------------------
| User / OPD Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // 🔥 INI YANG WAJIB DITAMBAH name('dashboard')
    Route::get('/dashboard', [LaporanController::class, 'index'])
        ->name('dashboard');

    Route::post('/laporan', [LaporanController::class, 'store']);
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin');

    Route::post('/admin/update/{id}', [AdminController::class, 'update']);
});
