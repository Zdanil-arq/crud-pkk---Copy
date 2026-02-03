<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

Route::get('/', function () {
    return view('layout/admin');
});
// Route::get('/', [ProductController::class, 'index'])->name('products.index');
