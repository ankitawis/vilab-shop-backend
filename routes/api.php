<?php

use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\CatalogController;
use App\Http\Controllers\Api\V1\CheckoutController;
use App\Http\Controllers\Api\V1\ShopAuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Storefront Catalog (Public)
    Route::get('/shop/home', [CatalogController::class, 'home']);
    Route::get('/shop/kits', [CatalogController::class, 'kits']);
    Route::get('/shop/kits/{sku}', [CatalogController::class, 'show']);
    Route::post('/shop/kits/{sku}/reviews', [CatalogController::class, 'submitReview']);
    Route::post('/shop/kits/{sku}/enquiries', [CatalogController::class, 'submitEnquiry']);
    Route::post('/shop/contact', [CatalogController::class, 'submitContact']);

    // Consumer Auth (Sanctum)
    Route::post('/auth/login', [ShopAuthController::class, 'login']);
    Route::post('/auth/register', [ShopAuthController::class, 'register']);
    Route::post('/auth/exchange', [ShopAuthController::class, 'exchange']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/auth/me', [ShopAuthController::class, 'me']);
        Route::put('/auth/profile', [ShopAuthController::class, 'updateProfile']);
        Route::post('/auth/logout', [ShopAuthController::class, 'logout']);

        // Cart
        Route::get('/cart', [CartController::class, 'index']);
        Route::post('/cart/items', [CartController::class, 'addItem']);
        Route::patch('/cart/items/{cartId}', [CartController::class, 'updateQuantity']);
        Route::delete('/cart/items/{cartId}', [CartController::class, 'removeItem']);
        Route::delete('/cart', [CartController::class, 'clearCart']);
        Route::post('/cart/apply-coupon', [CartController::class, 'applyCoupon']);

        // Checkout & Order History
        Route::get('/checkout/summary', [CheckoutController::class, 'summary']);
        Route::post('/checkout/razorpay-order', [CheckoutController::class, 'createOrder']);
        Route::post('/checkout/verify-payment', [CheckoutController::class, 'verifyPayment']);
        Route::get('/orders', [CheckoutController::class, 'orders']);
        Route::get('/orders/{checkoutId}', [CheckoutController::class, 'orderDetail']);
    });
});
