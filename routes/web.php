<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\Admin\EditorController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\TranslationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PublicArticleController;
use App\Http\Controllers\PublicProjectController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [PublicArticleController::class, 'home'])->name('home');
Route::get('articles', [PublicArticleController::class, 'index'])->name('articles.index');
Route::get('articles/{slug}', [PublicArticleController::class, 'show'])->name('articles.show');
Route::post('articles/{slug}/comments', [CommentController::class, 'store'])->middleware('throttle:5,1')->name('comments.store');
Route::get('projects', [PublicProjectController::class, 'index'])->name('projects.index');
Route::inertia('about', 'site/About');
Route::post('locale/{locale}', [LocaleController::class, 'update'])->name('locale.update');
Route::inertia('design-book', 'design-book/Index')->middleware('can:view-design-book');

Route::middleware(['auth', 'verified', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [ArticleController::class, 'index'])->name('articles.index');
    Route::get('articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('articles', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('media', [MediaController::class, 'index'])->name('media.index');
    Route::delete('media/{file}', [MediaController::class, 'destroy'])->name('media.destroy');
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::patch('users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::get('comments', [AdminCommentController::class, 'index'])->name('comments.index');
    Route::patch('comments/{comment}', [AdminCommentController::class, 'approve'])->name('comments.approve');
    Route::delete('comments/{comment}', [AdminCommentController::class, 'destroy'])->name('comments.destroy');
    Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::post('projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::put('projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    Route::post('editor/preview', [EditorController::class, 'preview'])->name('editor.preview');
    Route::post('editor/upload', [EditorController::class, 'upload'])->name('editor.upload');
    Route::get('articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
    Route::post('articles/{article}/translation', [TranslationController::class, 'store'])->middleware('throttle:10,1')->name('articles.translate');
    Route::patch('articles/{article}/restore', [ArticleController::class, 'restore'])->withTrashed()->name('articles.restore');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Login leads here; the starter kit page is empty, so admins go straight to their articles
    Route::get('dashboard', fn (Request $request) => $request->user()?->is_admin
        ? redirect()->route('admin.articles.index')
        : Inertia::render('Dashboard'))->name('dashboard');
});

require __DIR__.'/settings.php';
