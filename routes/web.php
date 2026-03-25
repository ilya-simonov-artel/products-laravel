<?php

use App\Http\Controllers\Web\PageController;
use Illuminate\Support\Facades\Route;

Route::middleware('jwt.guest')->get('/login', [PageController::class, 'login'])->name('login');

Route::redirect('/', '/products');
Route::get('/products', [PageController::class, 'products']);
Route::get('/products/create', [PageController::class, 'productCreate']);
Route::get('/products/{product}/edit', [PageController::class, 'productEdit']);

Route::get('/categories', [PageController::class, 'categories']);
Route::get('/categories/create', [PageController::class, 'categoryCreate']);
Route::get('/categories/{category}/edit', [PageController::class, 'categoryEdit']);
