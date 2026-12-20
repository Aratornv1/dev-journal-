<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'site/Home')->name('home');
Route::inertia('articles', 'site/Articles');
Route::inertia('articles/demo', 'site/Article');
Route::inertia('about', 'site/About');

// Static preview of the design; the admin pages need authentication before they get real data
Route::inertia('admin', 'admin/Articles');
Route::inertia('admin/articles/edit', 'admin/ArticleEdit');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
