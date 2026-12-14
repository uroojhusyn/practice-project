<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// ─── Public ──────────────────────────────────────────────────────────────────
Route::get('/', [AuthController::class, 'index'])->name('home');
Route::post('/login',  [AuthController::class, 'login'])->name('login');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Admin ───────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');

    // User CRUD
    Route::resource('admin/users', UserController::class)->names('admin.users');

    // Article moderation
    Route::get('/admin/articles',                   [AdminArticleController::class, 'index'])->name('admin.articles.index');
    Route::get('/admin/articles/{article}',         [AdminArticleController::class, 'show'])->name('admin.articles.show');
    Route::post('/admin/articles/{article}/approve',[AdminArticleController::class, 'approve'])->name('admin.articles.approve');
    Route::post('/admin/articles/{article}/reject', [AdminArticleController::class, 'reject'])->name('admin.articles.reject');
});

// ─── User ────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'user'])->group(function () {
    Route::get('/user/dashboard', [DashboardController::class, 'user'])->name('user.dashboard');

    // Articles
    Route::resource('articles', ArticleController::class);
});
