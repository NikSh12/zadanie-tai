<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BasketController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\OrderController;

Route::post('/order', [OrderController::class, 'store']);

Route::get('/', [ProductController::class, 'home']);
Route::get('/products', [ProductController::class, 'index']);
// NEWS
Route::post('/newsletter', [NewsletterController::class, 'store']);
// BASKET
Route::get('/basket', [BasketController::class, 'index']);
Route::post('/basket/add/{id}', [BasketController::class, 'add']);
Route::post('/basket/remove/{id}', [BasketController::class, 'remove']);
Route::post('/basket/increase/{id}', [BasketController::class, 'increase']);
Route::post('/basket/decrease/{id}', [BasketController::class, 'decrease']);