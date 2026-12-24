<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\MechanicDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $user = auth()->user();
    if ($user) {
        return redirect()->route($user->isMechanic() ? 'mechanic.dashboard' : 'customer.dashboard');
    }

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

    Route::get('/mechanic/dashboard', [MechanicDashboardController::class, 'index'])
        ->name('mechanic.dashboard');
    Route::patch('/mechanic/bookings/{booking}/status', [MechanicDashboardController::class, 'updateBooking'])
        ->name('mechanic.bookings.update');
    Route::post('/mechanic/bookings/{booking}/spareparts', [MechanicDashboardController::class, 'addBookingSparepart'])
        ->name('mechanic.bookings.spareparts.store');
    Route::delete('/mechanic/bookings/{booking}/spareparts/{bookingSparepart}', [MechanicDashboardController::class, 'removeBookingSparepart'])
        ->name('mechanic.bookings.spareparts.destroy');
    Route::post('/mechanic/spareparts', [MechanicDashboardController::class, 'storeSparepart'])
        ->name('mechanic.spareparts.store');
    Route::post('/mechanic/messages', [MechanicDashboardController::class, 'storeMessage'])
        ->name('mechanic.messages.store');
});