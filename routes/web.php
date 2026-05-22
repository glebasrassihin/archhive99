<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SellerRequestController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/ping', function() {
    return 'pong';
});

Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/catalog', [ProductController::class, 'catalog'])->name('catalog');

Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('product.edit');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    
    Route::get('/my-products', [ProductController::class, 'myProducts'])->name('my.products');
    Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
    Route::put('/product/{id}', [ProductController::class, 'update'])->name('product.update');
    Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('product.destroy');
    
    Route::get('/become-seller', [SellerRequestController::class, 'create'])->name('seller.request');
    Route::post('/become-seller', [SellerRequestController::class, 'store'])->name('seller.request.store');
    
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::post('/product/{id}/approve', [AdminController::class, 'approve'])->name('product.approve');
    Route::post('/product/{id}/reject', [AdminController::class, 'reject'])->name('product.reject');
    Route::delete('/product/{id}/destroy', [AdminController::class, 'destroy'])->name('product.destroy');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/seller-requests', [AdminController::class, 'sellerRequests'])->name('seller-requests');
    Route::post('/seller-requests/{id}/approve', [AdminController::class, 'approveRequest'])->name('seller-requests.approve');
    Route::post('/seller-requests/{id}/reject', [AdminController::class, 'rejectRequest'])->name('seller-requests.reject');
});

require __DIR__.'/auth.php';