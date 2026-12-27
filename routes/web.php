<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PrintQuoteController;
use App\Http\Controllers\PrintStudioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PrintStudioController::class, 'index'])->name('home');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegistration'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');
});
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
Route::get('/workspace', [PrintStudioController::class, 'workspace'])
    ->middleware('auth')
    ->name('workspace');
Route::get('/models', [PrintStudioController::class, 'models'])->name('models');
Route::get('/guide', [PrintStudioController::class, 'guide'])->name('guide');
Route::get('/printers', [PrintStudioController::class, 'printers'])->name('printers');
Route::post('/quotes', [PrintQuoteController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('quotes.store');
