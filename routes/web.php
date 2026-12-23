<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('student.dashboard')
        : redirect()->route('login');
});

// UI 01 - Log-in (FR-01), 5 tries per minute (NFR-03)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Student pages
    Route::prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
        Route::get('/find-parking', [StudentController::class, 'findParking'])->name('find-parking');

        Route::get('/reserve', [StudentController::class, 'reservePage'])->name('reserve');
        Route::post('/reserve', [StudentController::class, 'reserve'])->name('reserve.store');

        Route::get('/my-reservation', [StudentController::class, 'myReservation'])->name('reservation');
        Route::post('/reservations/{reservation}/check-in', [StudentController::class, 'checkIn'])->name('check-in');
        Route::post('/reservations/{reservation}/check-out', [StudentController::class, 'checkOut'])->name('check-out');
        Route::post('/reservations/{reservation}/cancel', [StudentController::class, 'cancel'])->name('cancel');

        Route::get('/profile', [StudentController::class, 'profile'])->name('profile');
    });
});