<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PersonalAccountController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/plant/{plant_id}', [HomeController::class, 'showPlant'])->name('plant.show');

Route::middleware('auth')->group(function () {
    Route::post('/plants/{plant_id}/add-to-collection', [HomeController::class, 'addToCollection'])
        ->name('collection.add');

    Route::delete('/plants/{plant_id}/remove-from-collection', [HomeController::class, 'removeFromCollection'])
        ->name('collection.remove');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendNewPassword'])->name('password.email');
});

Route::middleware('auth')->prefix('settings')->group(function () {
    Route::get('/', [PersonalAccountController::class, 'showSettings'])->name('settings');
    Route::get('/collection', [PersonalAccountController::class, 'showCollection'])->name('collection');

    Route::post('/avatar', [PersonalAccountController::class, 'updateAvatar'])->name('settings.avatar');
    Route::post('/profile', [PersonalAccountController::class, 'updateProfile'])->name('settings.profile');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
