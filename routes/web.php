<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('lang/{locale}', [LocaleController::class, 'index'])->name('change.language');

Route::middleware('auth')->group(function () {
	Route::get('/', [AppController::class, 'index'])->name('home');

	// Task Routes
	Route::prefix('tasks')->name('tasks.')->controller(TaskController::class)->group(function () {
		Route::get('/', 'index')->name('index');
		Route::get('/create', 'create')->name('create');
		Route::post('/', 'store')->name('store');
		Route::get('/{task}', 'show')->name('show');
		Route::get('/{task}/edit', 'edit')->name('edit');
		Route::delete('/{task}', 'destroy')->name('delete')->can('delete', 'task');
		Route::patch('/{task}', 'update')->name('update')->can('update', 'task');
		Route::post('/delete_old', 'deleteOldTasks')->name('deleteOld');
	});

	// Profile Routes
	Route::prefix('profile')->name('auth.')->controller(SessionController::class)->group(function () {
		Route::get('/', 'edit')->name('edit');
		Route::patch('/', 'update')->name('update');
	});
});

// Auth
Route::controller(SessionController::class)->group(function () {
	Route::get('/login', 'create')->name('login');
	Route::post('/login', 'store')->name('login.store');
	Route::post('/logout', 'destroy')->name('logout');
});
