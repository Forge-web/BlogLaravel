<?php

use App\Http\Controllers\BlogPostController;
use App\Http\Controllers\PostController as AdminPostController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('blog.index'))->name('index');

Route::prefix('admin')->as('admin.')->group(function () {
    Route::resource('posts', AdminPostController::class);
});

Route::prefix('blog')->as('blog.')->group(function () {
    Route::get('/', [BlogPostController::class, 'index'])->name('index');
    Route::get('/{post:slug}', [BlogPostController::class, 'show'])->name('show');
});