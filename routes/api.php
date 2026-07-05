<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\TestimonialController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\Admin\TransactionController;
use App\Http\Controllers\Api\Admin\UserController;
use App\Http\Controllers\Api\Admin\TestimonialController as AdminTestimonialController;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::get('/topup-products', [ProductController::class, 'topupProducts']);
Route::get('/joki-products', [ProductController::class, 'jokiProducts']);
Route::get('/testimonials', [TestimonialController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::post('/joki/orders', [OrderController::class, 'storeJoki']);
    Route::post('/topup/orders', [OrderController::class, 'storeTopup']);
    Route::get('/user/orders', [OrderController::class, 'index']);
    Route::get('/user/orders/{type}/{id}', [OrderController::class, 'show']);
    Route::post('/orders/{type}/{id}/upload-proof', [OrderController::class, 'uploadProof']);
    Route::get('/orders/{type}/{id}/receipt', [OrderController::class, 'receipt']);

    Route::get('/payment/{invoice_id}', [PaymentController::class, 'show']);

    Route::post('/testimonials', [TestimonialController::class, 'store']);

    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index']);

        Route::apiResource('/products', AdminProductController::class)->except(['create', 'edit']);

        Route::get('/transactions', [TransactionController::class, 'index']);
        Route::post('/transactions/{type}/{id}/status', [TransactionController::class, 'updateStatus']);

        Route::get('/users', [UserController::class, 'index']);
        Route::get('/users/{id}', [UserController::class, 'show']);
        Route::post('/users/{id}/toggle-status', [UserController::class, 'toggleStatus']);
        Route::delete('/users/{id}', [UserController::class, 'destroy']);

        Route::get('/testimonials', [AdminTestimonialController::class, 'index']);
        Route::delete('/testimonials/{id}', [AdminTestimonialController::class, 'destroy']);
    });
});
