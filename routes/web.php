<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Guest routes
|--------------------------------------------------------------------------
| Only users who are not logged in can access these routes.
*/

Route::middleware('guest')->group(function () {
    Route::get('/register', [UserController::class, 'create'])
        ->name('register');

    Route::post('/register', [UserController::class, 'store'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

/*
|--------------------------------------------------------------------------
| Protected routes
|--------------------------------------------------------------------------
| Only authenticated users can access these routes.
*/

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::resource('notes', NoteController::class);
    Route::patch('/notes/{note}/progress', [NoteController::class, 'updateProgress'])
        ->name('notes.progress');

    Route::resource('users', UserController::class)
        ->except(['create', 'store']);
});
