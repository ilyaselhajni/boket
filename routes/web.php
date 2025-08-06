<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;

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
Route::get('/listings', [HomeController::class, 'listings'])->name('listings');
Route::get('/cabins', [HomeController::class, 'cabins'])->name('cabins');
Route::get('/homes', [HomeController::class, 'homes'])->name('homes');
Route::get('/unique-stays', [HomeController::class, 'uniqueStays'])->name('unique.stays');
