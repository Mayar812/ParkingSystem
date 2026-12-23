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

// UI 01 - Log-in (FR-01)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

// Logged-in pages (NFR-03)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Student pages (NFR-04)
    Route::middleware('role:Student')->group(function () {
        Route::get('/student/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');
        Route::get('/student/find-parking', [StudentController::class, 'findParking'])->name('student.find-parking');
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