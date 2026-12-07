
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;

// Đăng nhập: không cần Token
Route::post('/login', [AuthController::class, 'login']);

// Các API yêu cầu đăng nhập
Route::middleware('auth:sanctum')->group(function () {

    // Đăng xuất
    Route::post('/logout', [AuthController::class, 'logout']);

    // Product: Customer và Admin đều được xem
    Route::apiResource('products', ProductController::class)
        ->only(['index', 'show']);

    // Category: Customer và Admin đều được xem
    Route::apiResource('categories', CategoryController::class)
        ->only(['index', 'show']);

    // Chỉ Admin được phép ghi dữ liệu
    Route::middleware('role:admin')->group(function () {

        Route::apiResource('products', ProductController::class)
            ->except(['index', 'show']);

        Route::apiResource('categories', CategoryController::class)
            ->except(['index', 'show']);
    });
});
