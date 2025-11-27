<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Author\PostController as AuthorPostController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('articles', ArticleController::class);
});

Route::middleware(['auth', 'role:author'])->prefix('author')->name('author.')->group(function () {
    Route::resource('posts', AuthorPostController::class)->except(['show']);
});
