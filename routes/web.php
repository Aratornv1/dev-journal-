<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'site/Home')->name('home');
Route::inertia('articles', 'site/Articles');
Route::inertia('articles/demo', 'site/Article');
Route::inertia('about', 'site/About');
Route::inertia('design-book', 'design-book/Index')->middleware('can:view-design-book');

Route::middleware(['auth', 'verified', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::inertia('/', 'admin/Articles')->name('articles.index');
    Route::inertia('articles/edit', 'admin/ArticleEdit')->name('articles.edit');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
