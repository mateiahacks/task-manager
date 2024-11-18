<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\TaskController;
use App\Http\Middleware\CheckAuth;
use Illuminate\Support\Facades\Route;

Route::get('lang/{locale}', [LocaleController::class, 'index'])->name('change.language');

Route::middleware([CheckAuth::class])->group(function () {
	Route::get('/', [AppController::class, 'index']);
	Route::get('/tasks', [TaskController::class, 'index']);
});

// Auth
Route::get('/login', [SessionController::class, 'create']);
Route::post('/login', [SessionController::class, 'store']);
Route::post('/logout', [SessionController::class, 'destroy']);
