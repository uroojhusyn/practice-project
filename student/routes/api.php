<?php

use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Api\Admin\UserController as AdminUserController;
use Illuminate\Support\Facades\Route;

// ─── Public ──────────────────────────────────────────────────────────────────
Route::post('/register', [AuthController::class, 'register'])->name('api.register');
Route::post('/login',    [AuthController::class, 'login'])->name('api.login');

// Public feed — approved articles visible to everyone
Route::get('/articles/approved', [ArticleController::class, 'approved'])->name('api.articles.approved');

// ─── Authenticated (any role) ─────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::get('/me',      [AuthController::class, 'me'])->name('api.me');

    // ─── User articles ────────────────────────────────────────────────────────
    Route::middleware('api.user')->group(function () {
        Route::get('/articles',           [ArticleController::class, 'index'])->name('api.articles.index');
        Route::post('/articles',          [ArticleController::class, 'store'])->name('api.articles.store');
        Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('api.articles.show');
        Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('api.articles.update');
        Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('api.articles.destroy');
    });

    // ─── Admin ────────────────────────────────────────────────────────────────
    Route::middleware('api.admin')->prefix('admin')->group(function () {

        // User management
        Route::get('/users',          [AdminUserController::class, 'index'])->name('api.admin.users.index');
        Route::post('/users',         [AdminUserController::class, 'store'])->name('api.admin.users.store');
        Route::get('/users/{user}',   [AdminUserController::class, 'show'])->name('api.admin.users.show');
        Route::put('/users/{user}',   [AdminUserController::class, 'update'])->name('api.admin.users.update');
        Route::delete('/users/{user}',[AdminUserController::class, 'destroy'])->name('api.admin.users.destroy');

        // Article moderation
        Route::get('/articles',                       [AdminArticleController::class, 'index'])->name('api.admin.articles.index');
        Route::get('/articles/{article}',             [AdminArticleController::class, 'show'])->name('api.admin.articles.show');
        Route::post('/articles/{article}/approve',    [AdminArticleController::class, 'approve'])->name('api.admin.articles.approve');
        Route::post('/articles/{article}/reject',     [AdminArticleController::class, 'reject'])->name('api.admin.articles.reject');
    });
});
