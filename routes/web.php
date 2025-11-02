<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\ProfileController;

// Halaman umum
Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/product', [HomeController::class, 'product'])->name('product');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/portofolio', [HomeController::class, 'portofolio'])->name('portofolio');

// Authentication routes
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes (Require Login)
Route::middleware('auth')->group(function () {
    // Consultation
    Route::get('/consultation', [ConsultationController::class, 'create'])->name('consultation');
    Route::post('/consultation', [ConsultationController::class, 'store'])->name('consultation.store');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/settings', [ProfileController::class, 'settings'])->name('settings');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
});
