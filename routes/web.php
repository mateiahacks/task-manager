<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

Route::get('lang/{locale}', [LocaleController::class, 'index'])->name('change.language');

Route::get('/', [AppController::class, 'index']);

Route::get('/login', [SessionController::class, 'create']);
