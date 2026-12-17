<?php

use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Bm3AiController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// Halaman Publik Portal Berita BM3 Newsroom
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/berita', [PublicController::class, 'articles'])->name('articles.index');
Route::get('/berita/{article:slug}', [PublicController::class, 'show'])->name('articles.show');
Route::get('/kategori/{category:slug}', [PublicController::class, 'category'])->name('articles.category');
Route::get('/news', [PublicController::class, 'articles'])->name('news.index');
Route::get('/news/{category:slug}', [PublicController::class, 'category'])->name('news.category');
Route::get('/editor/{user:username}', [PublicController::class, 'editor'])->name('editors.show');
Route::get('/agenda', [PublicController::class, 'agendas'])->name('agendas.index');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/feed.xml', [SitemapController::class, 'feed'])->name('feed');

// BM3-AI News Assistant (Publik, Backend-Only Gemini Integration)
Route::prefix('bm3-ai')->name('bm3-ai.')->group(function () {
    Route::get('/history', [Bm3AiController::class, 'history'])->name('history');
    Route::post('/chat', [Bm3AiController::class, 'chat'])->middleware('throttle:bm3-ai')->name('chat');
    Route::post('/reset', [Bm3AiController::class, 'reset'])->name('reset');
});

// Area Administrasi (/admin/)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/quick-draft', [DashboardController::class, 'quickDraft'])->name('quick-draft');

        Route::resource('articles', ArticleController::class)->except(['show']);
        Route::get('/articles/{article}/preview', [ArticleController::class, 'preview'])->name('articles.preview');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

        // Fitur Khusus Admin
        Route::middleware('role:admin')->group(function () {
            Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
            Route::resource('agendas', AgendaController::class)->except(['show']);
            Route::resource('users', UserController::class)->except(['show']);
            Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
            Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
        });
    });
});
