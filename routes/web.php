
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PortfolioController;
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

    // Halaman profil mahasiswa
    Route::get('/profile', ProfileController::class)
        ->name('profile');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Manajemen proyek
    Route::resource('projects', ProjectController::class);

    // Manajemen portofolio
    Route::get('/portfolios', [PortfolioController::class, 'index'])
        ->name('portfolios.index');

    Route::post('/portfolios', [PortfolioController::class, 'store'])
        ->name('portfolios.store');

    Route::delete('/portfolios/{portfolio}', [PortfolioController::class, 'destroy'])
        ->name('portfolios.destroy');
});
