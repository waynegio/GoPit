<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/customer/dashboard', [CustomerDashboardController::class, 'index'])
        ->name('customer.dashboard');
    Route::post('/customer/motorcycles', [CustomerDashboardController::class, 'storeMotorcycle'])
        ->name('customer.motorcycles.store');
    Route::post('/customer/bookings', [CustomerDashboardController::class, 'storeBooking'])
        ->name('customer.bookings.store');
    Route::post('/customer/messages', [CustomerDashboardController::class, 'storeMessage'])
        ->name('customer.messages.store');

    Route::get('/mechanic/dashboard', function () {
        return view('mechanic.dashboard');
    })->name('mechanic.dashboard');
});