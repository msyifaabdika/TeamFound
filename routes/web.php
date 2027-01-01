<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Auth\LoginController;

// Halaman utama tetap publik
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Halaman login hanya untuk pengguna yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');
});

// Halaman yang hanya dapat diakses setelah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    Route::get('/profile', ProfileController::class)
        ->name('profile');

    Route::resource('projects', ProjectController::class);
});
