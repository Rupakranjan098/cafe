<?php

use App\Http\Controllers\Api\AdminApiController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartApiController;
use App\Http\Controllers\Api\MenuApiController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\ReservationApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| RESTful API Routes (v1)
|--------------------------------------------------------------------------
| Protected with Sanctum Bearer tokens, strict object ownership checks,
| rate-limiting, and security audit logging.
*/

Route::prefix('v1')->middleware(['throttle:api'])->group(function () {

    // Authentication (Rate-limited to 10 requests/min to prevent brute-force)
    Route::prefix('auth')->middleware(['throttle:auth'])->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
        Route::get('/me', [AuthController::class, 'me'])->middleware('auth:sanctum');
    });

    // Public Menu & Catalog
    Route::get('/categories', [MenuApiController::class, 'categories']);
    Route::get('/products', [MenuApiController::class, 'products']);
    Route::get('/products/{slugOrId}', [MenuApiController::class, 'show']);

    // Cart Operations
    Route::get('/cart', [CartApiController::class, 'index']);
    Route::post('/cart/items', [CartApiController::class, 'addItem']);
    Route::put('/cart/items/{id}', [CartApiController::class, 'updateItem']);
    Route::delete('/cart/items/{id}', [CartApiController::class, 'removeItem']);
    Route::post('/cart/coupon', [CartApiController::class, 'applyCoupon']);

    // Order Tracking (Public by unique tracking order_number)
    Route::get('/orders/track/{orderNumber}', [OrderApiController::class, 'track']);

    // Table Reservation Checking & Booking (Public or Authenticated)
    Route::post('/reservations/check', [ReservationApiController::class, 'check']);
    Route::post('/reservations/book', [ReservationApiController::class, 'book']);

    // Customer Authenticated Endpoints (Sanctum Protected)
    Route::middleware('auth:sanctum')->group(function () {
        // Customer Orders (Enforces Strict Object Ownership)
        Route::get('/orders', [OrderApiController::class, 'index']);
        Route::get('/orders/{orderNumber}', [OrderApiController::class, 'show']);
        Route::post('/orders/checkout', [OrderApiController::class, 'checkout'])->middleware('throttle:checkout');

        // Customer Reservations (Enforces Strict Object Ownership)
        Route::get('/reservations', [ReservationApiController::class, 'myReservations']);
        Route::post('/reservations/{id}/cancel', [ReservationApiController::class, 'cancel']);

        // Admin & Staff Operations (Role Permission Check)
        Route::prefix('admin')->group(function () {
            Route::get('/dashboard', [AdminApiController::class, 'dashboard']);
            Route::get('/orders', [AdminApiController::class, 'orders']);
            Route::put('/orders/{id}/status', [AdminApiController::class, 'updateOrderStatus']);
            Route::get('/audit-logs', [AdminApiController::class, 'auditLogs']);
        });
    });
});
