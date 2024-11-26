<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('lang/{locale}', [LocaleController::class, 'index'])->name('change.language');

Route::middleware('auth')->group(function () {
	Route::get('/', [AppController::class, 'index'])->name('home');
	Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
	Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
	Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
	Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
	Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
	Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
		->name('tasks.delete')
		->can('delete', 'task');
	Route::patch('/tasks/{task}', [TaskController::class, 'update'])
		->name('tasks.update')
		->can('update', 'task');
	Route::post('/tasks/delete_old', [TaskController::class, 'deleteOldTasks'])
		->name('tasks.deleteOld');

	Route::get('/profile', [SessionController::class, 'edit'])->name('auth.edit');
	Route::patch('/profile', [SessionController::class, 'update'])->name('auth.update');
});

// Auth
Route::get('/login', [SessionController::class, 'create'])->name('login');
Route::post('/login', [SessionController::class, 'store'])->name('login.store');
Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
