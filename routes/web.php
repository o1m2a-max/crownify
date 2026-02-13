<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

Route::get('/', [HomeController::class, 'index']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/cart', [CartController::class, 'index']);

Route::post('/cart/add', [CartController::class, 'add']);
Route::post('/cart/clear', [CartController::class, 'clear']);
