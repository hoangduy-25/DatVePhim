<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// UC-01 -> UC-03: Authentication & Password Recovery
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForm'])->name('password.request');
    Route::post('/forgot-password/lookup', [ForgotPasswordController::class, 'lookupQuestion'])->name('password.lookup');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.reset.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// UC-23 -> UC-25: Profile, Security Question & Password Management
Route::middleware('auth')->prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('index');
    Route::put('/info', [ProfileController::class, 'update'])->name('update');
    Route::put('/security-question', [ProfileController::class, 'updateSecurityQuestion'])->name('security-question');
    Route::put('/password', [ProfileController::class, 'changePassword'])->name('password');
});
