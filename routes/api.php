<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PhotoboothController;

Route::get('/state', [ApiController::class, 'state']);
Route::get('/products', [ApiController::class, 'getProducts']);
Route::get('/products/{id}', [ApiController::class, 'getProduct']);
Route::get('/reviews', [ApiController::class, 'getReviews']);
Route::get('/orders', [ApiController::class, 'getOrders']);
Route::get('/bookings', [ApiController::class, 'getBookings']);
Route::get('/frames', [ApiController::class, 'getFrames']);
Route::get('/stickers', [ApiController::class, 'getStickers']);

// Auth
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/google', [AuthController::class, 'loginWithGoogle']);
Route::post('/auth/logout', [AuthController::class, 'logout']);

// Checkout / Orders
Route::post('/orders', [CheckoutController::class, 'processOrder']);
Route::post('/wishlist/toggle', [ProfileController::class, 'toggleWishlist']);
Route::post('/reviews', [ProfileController::class, 'addReview']);
Route::middleware('auth')->post('/photobooth/book', [PhotoboothController::class, 'bookSlot']);
