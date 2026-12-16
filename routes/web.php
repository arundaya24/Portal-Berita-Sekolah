<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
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

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/quick-draft', [DashboardController::class, 'quickDraft'])->name('quick-draft');

        // Berita (Admin & Editor, dibatasi ArticlePolicy)
        Route::resource('articles', ArticleController::class)->except(['show']);

        // Fitur Khusus Admin
        Route::middleware('role:admin')->group(function () {
            Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
        });
    });
});
