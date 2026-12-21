<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\EditorController;
use App\Http\Controllers\PublicArticleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicArticleController::class, 'home'])->name('home');
Route::get('articles', [PublicArticleController::class, 'index'])->name('articles.index');
Route::get('articles/{slug}', [PublicArticleController::class, 'show'])->name('articles.show');
Route::inertia('about', 'site/About');
Route::inertia('design-book', 'design-book/Index')->middleware('can:view-design-book');

Route::middleware(['auth', 'verified', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [ArticleController::class, 'index'])->name('articles.index');
    Route::get('articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('articles', [ArticleController::class, 'store'])->name('articles.store');
    Route::post('editor/preview', [EditorController::class, 'preview'])->name('editor.preview');
    Route::post('editor/upload', [EditorController::class, 'upload'])->name('editor.upload');
    Route::get('articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
    Route::patch('articles/{article}/restore', [ArticleController::class, 'restore'])->withTrashed()->name('articles.restore');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
