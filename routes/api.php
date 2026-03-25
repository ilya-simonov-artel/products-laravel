<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Middleware\AutoDocCollectMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(['api', AutoDocCollectMiddleware::class])->prefix('v1')->group(function (): void {
    Route::post('/login', [AuthController::class, 'login'])->middleware('guest');

    Route::middleware(['jwt.auth'])->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/fetchUser', [AuthController::class, 'fetchUser']);

        Route::get('products', [ProductController::class, 'index']);
        Route::get('products/{product}', [ProductController::class, 'show']);

        Route::get('categories', [CategoryController::class, 'index']);
        Route::get('categories/{category}', [CategoryController::class, 'show']);

        Route::delete('products/{product}', [ProductController::class, 'delete']);
        Route::delete('categories/{category}', [CategoryController::class, 'delete']);

        Route::put('products/{product}', [ProductController::class, 'update']);
        Route::put('categories/{category}', [CategoryController::class, 'update']);

        Route::post('products', [ProductController::class, 'store']);
        Route::post('categories', [CategoryController::class, 'store']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
    });
});
