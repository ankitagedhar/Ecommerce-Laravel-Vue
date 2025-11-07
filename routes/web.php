<?php

use App\Http\Controllers\AdminFrontController;
use App\Http\Controllers\UserFrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UserFrontController::class, 'homeSection'])->name('web.home');
Route::get('/login', [UserFrontController::class, 'loginSection'])->name('web.login');
Route::get('/otp-check', [UserFrontController::class, 'verifyOtpSection'])->name('web.otp-check');
Route::get('/profile', [UserFrontController::class, 'profileSection'])->name('web.profile');
Route::get('/wish-list', [UserFrontController::class, 'wishListSection'])->name('web.wish-list');
Route::get('/cart-list', [UserFrontController::class, 'cartListSection'])->name('web.cart-list');
Route::get('/product-overviews/{id?}', [UserFrontController::class, 'productOverviewsSection'])->name('web.product-overviews');
Route::get('/policy', [UserFrontController::class, 'policySection'])->name('web.policy');
Route::get('/product-by-brand/{id?}', [UserFrontController::class, 'productByBrandSection'])->name('web.product-by-brand');
Route::get('/product-by-category/{id?}', [UserFrontController::class, 'productByCategorySection'])->name('web.product-by-category');

Route::group(['prefix' => 'admin'], function () {
    Route::get('/dashboard', [AdminFrontController::class, 'dashboardSection'])->name('web.admin.dashboard');
    Route::get('/product', [AdminFrontController::class, 'productSection'])->name('web.admin.product');
    Route::get('/category', [AdminFrontController::class, 'categorySection'])->name('web.admin.category');
    Route::get('/brand', [AdminFrontController::class, 'brandSection'])->name('web.admin.brand');

});
