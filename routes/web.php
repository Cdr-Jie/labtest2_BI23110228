<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PromotionController;


Route::get('/', function () {
    return view('index');
})->name('index');


Route::get('/info', function () {
    return view('info');
})->name('info');

// Registration
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Home page (protected)
Route::get('/home', function () {
    if (!session('user_id')) return redirect()->route('login');
    return view('home');
})->name('home');

use App\Http\Controllers\OrderController;

Route::get('/order', [OrderController::class, 'create'])->name('order.create');
Route::post('/order', [OrderController::class, 'store'])->name('order.store');

Route::get('/viewlocations', function () {
    return view('view-locations');
})->name('viewlocations');

// Display all promotions
Route::get('/promotions', [PromotionController::class, 'index'])->name('promotions.index');

// Optional: Admin routes
Route::get('/promotions/create', [PromotionController::class, 'create'])->name('promotions.create');
Route::post('/promotions', [PromotionController::class, 'store'])->name('promotions.store');