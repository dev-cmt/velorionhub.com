<?php

use App\Http\Controllers\Auth\JwtAuthController;
use App\Http\Controllers\Api\AiAgentController;
use App\Http\Controllers\Api\AppController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ThemeSyncController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [JwtAuthController::class, 'register']);
Route::post('/login', [JwtAuthController::class, 'login']);

// Protected routes (JWT required)
Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [JwtAuthController::class, 'logout']);
    Route::post('/refresh', [JwtAuthController::class, 'refresh']);
});

// Route::post('/token/check-courier', [AiAgentController::class, 'checkManualy'])->middleware('token.valid');
Route::post('/ai-agent', [AiAgentController::class, 'aiAgent']);


/*
|--------------------------------------------------------------------------
| App API Routes  –  Store-Wise Data / Products / Categories / Sliders / Suppliers
|--------------------------------------------------------------------------
*/
Route::prefix('v1/app')->group(function () {
    // Store-wise data
    Route::get('/store/{store_id}',                 [AppController::class, 'storeData']);

    // Products filtered by store
    Route::get('/products/{store_id}',              [AppController::class, 'products']);
    Route::get('/product-description/{product_id}', [AppController::class, 'productDescription']);

    // Categories filtered by store
    Route::get('/categories/{store_id}',            [AppController::class, 'categories']);

    // Sliders & Promotion Banners filtered by store
    Route::get('/sliders/{store_id}',               [AppController::class, 'sliders']);
    Route::get('/banners/{store_id}',               [AppController::class, 'banners']);

    // Review Ratings filtered by store
    Route::get('/reviews/{store_id}',               [AppController::class, 'reviews']);

    // Shipping Methods (store-filtered or global)
    Route::get('/shipping-methods/{store_id?}',     [AppController::class, 'shippingMethods']);

    // Pages (store-filtered & global)
    Route::get('/pages/{store_id}',                 [AppController::class, 'pages']);
    Route::get('/page/{store_id}/{slug}',           [AppController::class, 'page']);
});

Route::post('/v1/incomplete/create', [OrderController::class, 'incompleteOrder']);
Route::post('/v1/order/create',      [OrderController::class, 'orderStore']);
Route::post('/v1/review/create',     [OrderController::class, 'reviewStore']);

// Receive theme ZIP package from Main Store
Route::post('/v1/theme/sync', [ThemeSyncController::class, 'receive']);

