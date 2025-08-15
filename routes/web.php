<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

// Home page and product listing
Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');

// Cart routes
Route::get('cart', [CartController::class, 'index'])->name('cart.index');
Route::get('cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('cart/remove', [CartController::class, 'remove'])->name('cart.remove');

// Checkout routes
Route::get('checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('checkout', [CheckoutController::class, 'store'])->name('checkout.store');