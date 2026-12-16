<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', function () {
            return 'Selamat datang, ' . auth()->user()->name . ' (' . auth()->user()->role . ')';
        })->name('dashboard');

        // Fitur Khusus Admin
        Route::middleware('role:admin')->group(function () {
            Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
        });
    });
});
