<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login' );

Route::get('/dashboard', [ProductController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

    Route::middleware('auth')->group(function () {

    Route::resource('products', ProductController::class);
});

require __DIR__.'/auth.php';