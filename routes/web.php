<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PhotoboothController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApiController;

// Home routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index']);
Route::get('/home.html', [HomeController::class, 'index']);

// Product routes
Route::get('/product', [ProductController::class, 'index'])->name('product');
Route::get('/product.html', [ProductController::class, 'index']);
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.detail');
Route::get('/detail_product', [ProductController::class, 'show']);
Route::get('/detail_product.html', [ProductController::class, 'show']);

// Cart routes
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::get('/cart.html', [CartController::class, 'index']);

// Checkout flow
Route::get('/auth', [CheckoutController::class, 'details'])->name('checkout.auth');
Route::get('/auth.html', [CheckoutController::class, 'details']);
Route::get('/shipping', [CheckoutController::class, 'shipping'])->name('checkout.shipping');
Route::get('/shipping.html', [CheckoutController::class, 'shipping']);
Route::get('/payment', [CheckoutController::class, 'payment'])->name('checkout.payment');
Route::get('/payment.html', [CheckoutController::class, 'payment']);
Route::get('/receipt', [CheckoutController::class, 'receipt'])->name('checkout.receipt');
Route::get('/receipt.html', [CheckoutController::class, 'receipt']);
Route::post('/checkout/process', [CheckoutController::class, 'processOrder'])->name('checkout.process');

// Auth routes (Standard + Google OAuth)
Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
Route::get('/login.html', [AuthController::class, 'loginPage']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'registerPage'])->name('register');
Route::get('/register.html', [AuthController::class, 'registerPage']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/auth/register', [AuthController::class, 'register']);

// Google OAuth Real Sign-In
Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');
Route::post('/auth/google', [AuthController::class, 'loginWithGoogle'])->name('google.api');
Route::post('/login/google', [AuthController::class, 'loginWithGoogle']);

Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Profile routes
Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
Route::get('/profile.html', [ProfileController::class, 'index']);
Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
Route::post('/profile/wishlist/toggle', [ProfileController::class, 'toggleWishlist'])->name('profile.wishlist.toggle');
Route::post('/profile/review/add', [ProfileController::class, 'addReview'])->name('profile.review.add');
Route::post('/profile/review/{id}/delete', [ProfileController::class, 'deleteReview'])->name('profile.review.delete');

// Photobooth routes
Route::middleware('auth')->group(function () {
	Route::get('/photobooth', [PhotoboothController::class, 'index'])->name('photobooth');
	Route::get('/photobooth.html', [PhotoboothController::class, 'index']);
	Route::post('/photobooth/book', [PhotoboothController::class, 'bookSlot'])->name('photobooth.book');
});

// Admin Panel routes
Route::middleware('admin')->group(function () {
	Route::get('/admin', [AdminController::class, 'index'])->name('admin');
	Route::get('/admin.html', [AdminController::class, 'index']);
	Route::post('/admin/photobooth-results', [PhotoboothController::class, 'saveResult'])->name('admin.photobooth-results.store');
	Route::get('/admin/photobooth-results/{photoboothResult}/image', [PhotoboothController::class, 'resultImage'])->name('admin.photobooth-results.image');
	Route::get('/admin/photobooth-results/{photoboothResult}/download', [PhotoboothController::class, 'downloadResult'])->name('admin.photobooth-results.download');
	Route::post('/admin/products/add', [AdminController::class, 'addProduct'])->name('admin.products.add');
	Route::post('/admin/products/{id}/update', [AdminController::class, 'updateProduct'])->name('admin.products.update');
	Route::post('/admin/products/{id}/delete', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
	Route::post('/admin/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.status');
	Route::post('/admin/orders/{id}/delete', [AdminController::class, 'deleteOrder'])->name('admin.orders.delete');
	Route::post('/admin/users/{id}/toggle-block', [AdminController::class, 'toggleUserBlock'])->name('admin.users.block');
	Route::post('/admin/users/{id}/delete', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
	Route::post('/admin/frames/add', [AdminController::class, 'addFrame'])->name('admin.frames.add');
	Route::post('/admin/frames/{id}/delete', [AdminController::class, 'deleteFrame'])->name('admin.frames.delete');
	Route::post('/admin/stickers/add', [AdminController::class, 'addSticker'])->name('admin.stickers.add');
	Route::post('/admin/stickers/{id}/delete', [AdminController::class, 'deleteSticker'])->name('admin.stickers.delete');
	Route::post('/admin/bookings/{id}/status', [AdminController::class, 'updateBookingStatus'])->name('admin.bookings.status');
	Route::post('/admin/bookings/{id}/delete', [AdminController::class, 'deleteBooking'])->name('admin.bookings.delete');
});
