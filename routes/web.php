<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HostController;

// Home page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/become-host', [HomeController::class, 'becomeHost'])->name('become.host');
});

// Public property routes
Route::get('/explore', [HomeController::class, 'explore'])->name('explore');
Route::get('/listings', [PropertyController::class, 'index'])->name('listings');
Route::get('/properties/{id}', [PropertyController::class, 'show'])->name('properties.show');
Route::get('/properties/{id}/availability', [PropertyController::class, 'getAvailability'])->name('properties.availability');
Route::get('/search', [PropertyController::class, 'search'])->name('properties.search');
Route::get('/cabins', [PropertyController::class, 'cabins'])->name('cabins');
Route::get('/homes', [PropertyController::class, 'homes'])->name('homes');
Route::get('/unique-stays', [PropertyController::class, 'uniqueStays'])->name('unique.stays');

// Protected property routes
Route::middleware(['auth'])->group(function () {
    Route::post('/properties/{id}/book', [PropertyController::class, 'book'])->name('properties.book');
    Route::post('/properties/{id}/review', [PropertyController::class, 'storeReview'])->name('properties.review');
});

// Stripe payment routes
Route::middleware(['auth'])->group(function () {
    Route::post('/stripe/create-checkout-session', [StripeController::class, 'createCheckoutSession'])->name('stripe.checkout');
    Route::post('/stripe/refund', [StripeController::class, 'createRefund'])->name('stripe.refund');
});

Route::get('/stripe/success', [StripeController::class, 'success'])->name('stripe.success');
Route::get('/stripe/cancel', [StripeController::class, 'cancel'])->name('stripe.cancel');
Route::post('/stripe/webhook', [StripeController::class, 'webhook'])->name('stripe.webhook');

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Property management
    Route::get('/properties', [AdminController::class, 'properties'])->name('properties.index');
    Route::get('/properties/{id}', [AdminController::class, 'showProperty'])->name('properties.show');
    Route::post('/properties/{id}/approve', [AdminController::class, 'approveProperty'])->name('properties.approve');
    Route::post('/properties/{id}/reject', [AdminController::class, 'rejectProperty'])->name('properties.reject');

    // User management
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::get('/users/{id}', [AdminController::class, 'showUser'])->name('users.show');
    Route::post('/users/{id}/role', [AdminController::class, 'updateUserRole'])->name('users.role');
    Route::post('/users/{id}/approve', [AdminController::class, 'approveUser'])->name('users.approve');
    Route::post('/users/{id}/reject', [AdminController::class, 'rejectUser'])->name('users.reject');

    // Booking management
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings.index');

    // Review management
    Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews.index');
    Route::post('/reviews/{id}/approve', [AdminController::class, 'approveReview'])->name('reviews.approve');
    Route::post('/reviews/{id}/reject', [AdminController::class, 'rejectReview'])->name('reviews.reject');

    // Analytics
    Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');
});

// Host routes
Route::middleware(['auth', 'verified'])->prefix('host')->name('host.')->group(function () {
    Route::get('/dashboard', [HostController::class, 'dashboard'])->name('dashboard');
    Route::get('/create-property', [HostController::class, 'create'])->name('create-property');
    Route::post('/properties', [HostController::class, 'store'])->name('properties.store');
    Route::get('/properties/{id}', [HostController::class, 'show'])->name('properties.show');
    Route::get('/properties/{id}/edit', [HostController::class, 'edit'])->name('properties.edit');
    Route::put('/properties/{id}', [HostController::class, 'update'])->name('properties.update');
});
