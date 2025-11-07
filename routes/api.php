<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\TokenAuthMiddleware;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BrandController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\ProductOverviewController;
use App\Http\Controllers\Api\V1\ProductSliderController;
use App\Http\Controllers\Api\V1\CustomerRecordController;
use App\Http\Controllers\Api\V1\InvoiceController;
use App\Http\Controllers\Api\V1\ProductReviewController;
use App\Http\Controllers\Api\V1\WishlistController;
use App\Http\Middleware\AdminAuthenticationMiddleware;
use App\Http\Controllers\Api\ProductRecommendationController;

// Auth Routes
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'userLogin']);
    Route::post('otp-check', [AuthController::class, 'verifyOtp']);
});

// Public Routes
Route::apiResource('brands', BrandController::class)->only(['index']);
Route::apiResource('categories', CategoryController::class)->only(['index']);
Route::apiResource('products', ProductController::class)->only(['index', 'show']);
Route::apiResource('product-overviews', ProductOverviewController::class)->only(['index', 'show']);
Route::apiResource('product-sliders', ProductSliderController::class)->only(['index']);
Route::apiResource('product-reviews', ProductReviewController::class)->only(['index']);

Route::apiResource('brand-list', BrandController::class)->only('index');
Route::apiResource('category-list', CategoryController::class)->only('index');
Route::apiResource('items', ProductController::class)->only(['index', 'show']);
Route::apiResource('item-details', ProductOverviewController::class)->only(['index', 'show']);
Route::apiResource('sliders', ProductSliderController::class)->only('index');
Route::apiResource('feedback', ProductReviewController::class)->only('index');
Route::get('/products/{id}/recommendations', [ProductRecommendationController::class, 'recommendations']);
Route::get('slider-images', function () {
        $files = File::files(public_path('storage/products'));

        $images = collect($files)->map(function ($file) {
            return [
                'image' => asset('storage/products/' . $file->getFilename()),
                'title' => ucfirst(pathinfo($file->getFilename(), PATHINFO_FILENAME)),
                'price' => '$99', // or dynamic if you have data
                'product_id' => 1, // or dynamic
            ];
        });

        return response()->json($images);
    });
Route::group(['middleware' => TokenAuthMiddleware::class], function () {

    // Auth Routes
    Route::group(['prefix' => 'auth'], function () {
        Route::post('logout', [AuthController::class, 'userLogout']);
    });

    // User Routes
    Route::group(['prefix' => 'user'], function () {
        Route::apiResource('profiles', CustomerRecordController::class)->only(['store', 'show', 'update']);
    });

    // Customer Routes
    Route::apiResource('carts', CartController::class)->only(['index', 'store', 'destroy']);
    Route::apiResource('wishlists', WishlistController::class)->only(['index', 'store', 'destroy']);
    Route::apiResource('reviews', ProductReviewController::class)->only(['index', 'store', 'update', 'destroy']);

    // Checkout Routes
    Route::apiResource('invoices', InvoiceController::class)->only(['index', 'store', 'show']);
    Route::get('/stripe/success/{invoice}', [InvoiceController::class, 'stripeSuccess'])->name('stripe.success');
    Route::get('/stripe/cancel/{invoice}', [InvoiceController::class, 'stripeCancel'])->name('stripe.cancel');
    // Admin Routes
    Route::group(['prefix' => 'admin', 'middleware' => AdminAuthenticationMiddleware::class], function () {

        Route::apiResource('brands', BrandController::class);
        Route::post('brands/{brand}', [BrandController::class, 'update']); // Update product with post, if PATCH OR PUT method not working

        Route::apiResource('categories', CategoryController::class);
        Route::post('categories/{category}', [CategoryController::class, 'update']); // Update product with post, if PATCH OR PUT method not working

        Route::apiResource('products', ProductController::class);
        Route::post('products/{product}', [ProductController::class, 'update']); // Update product with post, if PATCH OR PUT method not working

        Route::apiResource('product-overviews', ProductOverviewController::class);
        Route::post('product-overviews/{product_overview}', [ProductOverviewController::class, 'update']); // Update product with post, if PATCH OR PUT method not working

        Route::apiResource('product-sliders', ProductSliderController::class);

    });
});



