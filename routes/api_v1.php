<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\UserProductsController;
use Illuminate\Support\Facades\Route;

// Public routes: no token needed
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Authors are read only: list and show
Route::apiResource('authors', AuthorsController::class)->only(['index', 'show']);

// Products endpoints
Route::apiResource('products', ProductController::class)->only(['index', 'show', 'store', 'destroy']);

// Protected routes: the auth:api middleware rejects requests without a token
Route::middleware('auth:api')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });

    // Products of one user: /users/{user}/products
    Route::apiResource('users.products', UserProductsController::class)
        ->only(['index', 'store', 'destroy'])
        ->scoped(); // the product must belong to the user in the URL (otherwise 404)[cite: 7, 10]

    // PUT and PATCH use our own method names, so they are registered by hand
    Route::put('users/{user}/products/{product}', [UserProductsController::class, 'replace'])
        ->scopeBindings();
    Route::patch('users/{user}/products/{product}', [UserProductsController::class, 'update'])
        ->scopeBindings();

    Route::put('products/{product}', [ProductController::class, 'replace']);
    Route::patch('products/{product}', [ProductController::class, 'update']);
});