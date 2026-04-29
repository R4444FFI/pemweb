<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

Route::get('/', fn() => redirect()->route('books.index'))->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', fn() => view('dashboard'))->name('dashboard');
});

Route::resource('books', BookController::class);