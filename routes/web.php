<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return redirect()->route('books.index');
});

// IMPORTANT: Custom routes using wildcards must be placed BEFORE resource routes
// to prevent the Route::resource wildcard ({book}) from intercepting 'trashed' 
Route::get('/books/trashed', [BookController::class, 'trashed'])->name('books.trashed');
Route::patch('/books/{id}/restore', [BookController::class, 'restore'])->name('books.restore');

// Book Resource Routes
Route::resource('books', BookController::class);
