<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/profile', ProfileController::class)
    ->name('profile');

Route::resource('projects', ProjectController::class);
