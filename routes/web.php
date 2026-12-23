<?php

use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\SpaceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Home: each role goes to its own dashboard
Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->role === 'Administrator'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('student.dashboard');
});

// UI 01 - Log-in (FR-01), 5 tries per minute (NFR-03)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Student pages (NFR-04)
    Route::middleware('role:Student')->prefix('student')->name('student.')->group(function () {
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

    // Administrator pages (NFR-05)
    Route::middleware('role:Administrator')->prefix('admin')->name('admin.')->group(function () {
        // UI 07: Parking Spaces tab (FR-12, FR-13, FR-14)
        Route::get('/dashboard', [SpaceController::class, 'index'])->name('dashboard');
        Route::get('/spaces/create', [SpaceController::class, 'create'])->name('spaces.create');
        Route::post('/spaces', [SpaceController::class, 'store'])->name('spaces.store');
        Route::get('/spaces/{space}/edit', [SpaceController::class, 'edit'])->name('spaces.edit');
        Route::put('/spaces/{space}', [SpaceController::class, 'update'])->name('spaces.update');
        Route::patch('/spaces/{space}/status', [SpaceController::class, 'toggleStatus'])->name('spaces.status');
        Route::delete('/spaces', [SpaceController::class, 'destroy'])->name('spaces.destroy');

        // Reservations tab (FR-15) and Parking Statistics tab (FR-16)
        Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations');
        Route::get('/statistics', [AdminReservationController::class, 'statistics'])->name('statistics');
    });
});