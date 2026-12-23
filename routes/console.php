<?php

use App\Models\Reservation;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// FR-10: every minute, expire reservations not checked in within 15 minutes.
// Laragon does not run the scheduler by itself: keep `php artisan schedule:work` running.
Schedule::command('reservations:expire')->everyMinute();

// Just after midnight, yesterday's reservations still Checked In become Completed
Schedule::call(fn () => Reservation::completeCheckedIn())->daily()->name('complete-checked-in');
