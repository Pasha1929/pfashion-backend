<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Api\TransactionController;


Route::get('/check', function () {
    return response()->json(['message' => 'API route works crz !']);
});


// Auth
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Event API
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::post('/products', [ProductController::class, 'store']);
Route::put('/products/{id}', [ProductController::class, 'update']);
Route::delete('/products/{id}', [ProductController::class, 'destroy']);



// Route::middleware('api.token')->group(function () {
//     Route::get('/products', [ProductController::class, 'index']);
//     Route::get('/products/{id}', [ProductController::class, 'show']); 
//     Route::post('/products', [ProductController::class, 'store']);
//     Route::put('/products/{id}', [ProductController::class, 'update']);
//     Route::delete('/products/{id}', [ProductController::class, 'destroy']);
// });

// Route::get('/cart', function () {
//     return response()->json([
//         'cart' => session('cart', [])
//     ]);
// });

// routes/api.php

// Route::middleware('auth:sanctum')->group(function () {
//     Route::get('/cart', [CartController::class, 'index']);
//     Route::post('/cart', [CartController::class, 'store']);
// });
