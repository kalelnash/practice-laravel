<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Resources\TaskResource;
use Illuminate\Support\Facades\Route;

Route::get('/my-tasks-json', function () {
    return TaskResource::collection(auth()->user()->tasks()->with('category')->get());
})->middleware('auth');

// Send the home page "/" straight to the tasks page
Route::redirect('/', '/tasks');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/tasks', [TaskController::class, 'index'])
        ->name('tasks.index');

    Route::post('/tasks', [TaskController::class, 'store'])
        ->name('tasks.store');

    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])
        ->name('tasks.edit');

    Route::get('/tasks/{task}', [TaskController::class, 'show'])
        ->name('tasks.show')
        ->missing(fn () => redirect()->route('tasks.index')
            ->with('error', 'This task was not found. It may have been deleted.'));

    Route::put('/tasks/{task}', [TaskController::class, 'update'])
        ->name('tasks.update');

    Route::patch('/tasks/{task}/completion', [TaskController::class, 'toggle'])
        ->name('tasks.toggle-completion');

    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
        ->name('tasks.destroy');

    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
});

// 1. The simplest API: return an array, and Laravel turns it into JSON
Route::get('/hello-api', function () {
    return ['message' => 'Hello from my API', 'time' => now()];
});

// 2. Your own tasks as JSON (you must be logged in, like the web pages)
Route::get('/my-tasks-json', function () {
    return TaskResource::collection(auth()->user()->tasks()->with('category')->get());
})->middleware('auth');
