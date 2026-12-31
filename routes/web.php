<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\MechanicDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $user = auth()->user();
    if ($user) {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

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
    Route::get('/customer/active-service', [CustomerDashboardController::class, 'activeService'])
        ->name('customer.active-service');
    Route::get('/customer/history', [CustomerDashboardController::class, 'history'])
        ->name('customer.history');
    Route::post('/customer/motorcycles', [CustomerDashboardController::class, 'storeMotorcycle'])
        ->name('customer.motorcycles.store');
    Route::post('/customer/bookings', [CustomerDashboardController::class, 'storeBooking'])
        ->name('customer.bookings.store');
    Route::post('/customer/messages', [CustomerDashboardController::class, 'storeMessage'])
        ->name('customer.messages.store');
    Route::get('/customer/motorcycles/{motorcycle}/messages', [CustomerDashboardController::class, 'pollMessages'])
        ->name('customer.messages.poll');
    Route::get('/customer/motorcycles/{motorcycle}/active-booking', [CustomerDashboardController::class, 'pollActiveBooking'])
        ->name('customer.active-booking.poll');

    Route::get('/mechanic/dashboard', [MechanicDashboardController::class, 'index'])
        ->name('mechanic.dashboard');
    Route::get('/mechanic/spareparts', [MechanicDashboardController::class, 'sparepartsIndex'])
        ->name('mechanic.spareparts.index');
    Route::get('/mechanic/bookings/{booking}', [MechanicDashboardController::class, 'bookingDetail'])
        ->name('mechanic.bookings.show');
    Route::patch('/mechanic/bookings/{booking}/status', [MechanicDashboardController::class, 'updateBooking'])
        ->name('mechanic.bookings.update');
    Route::post('/mechanic/bookings/{booking}/spareparts', [MechanicDashboardController::class, 'addBookingSparepart'])
        ->name('mechanic.bookings.spareparts.store');
    Route::delete('/mechanic/bookings/{booking}/spareparts/{bookingSparepart}', [MechanicDashboardController::class, 'removeBookingSparepart'])
        ->name('mechanic.bookings.spareparts.destroy');
    Route::post('/mechanic/messages', [MechanicDashboardController::class, 'storeMessage'])
        ->name('mechanic.messages.store');
    Route::get('/mechanic/bookings/{booking}/messages', [MechanicDashboardController::class, 'pollMessages'])
        ->name('mechanic.messages.poll');

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');
    Route::get('/admin/mechanics', [AdminDashboardController::class, 'mechanics'])
        ->name('admin.mechanics.index');
    Route::get('/admin/spareparts', [AdminDashboardController::class, 'spareparts'])
        ->name('admin.spareparts.index');
    Route::get('/admin/customers', [AdminDashboardController::class, 'customers'])
        ->name('admin.customers.index');
    Route::get('/admin/bookings', [AdminDashboardController::class, 'bookingHistory'])
        ->name('admin.bookings.index');
    Route::post('/admin/mechanics', [AdminDashboardController::class, 'storeMechanic'])
        ->name('admin.mechanics.store');
    Route::patch('/admin/mechanics/{mechanic}', [AdminDashboardController::class, 'updateMechanic'])
        ->name('admin.mechanics.update');
    Route::delete('/admin/mechanics/{mechanic}', [AdminDashboardController::class, 'destroyMechanic'])
        ->name('admin.mechanics.destroy');
    Route::post('/admin/spareparts', [AdminDashboardController::class, 'storeSparepart'])
        ->name('admin.spareparts.store');
    Route::patch('/admin/spareparts/{sparepart}', [AdminDashboardController::class, 'updateSparepart'])
        ->name('admin.spareparts.update');
    Route::delete('/admin/spareparts/{sparepart}', [AdminDashboardController::class, 'destroySparepart'])
        ->name('admin.spareparts.destroy');
});