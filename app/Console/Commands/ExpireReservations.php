<?php

namespace App\Console\Commands;

use App\Models\Reservation;
use Illuminate\Console\Command;

class ExpireReservations extends Command
{
    protected $signature = 'reservations:expire';

    protected $description = 'Expire reservations not checked in within 15 minutes, and complete reservations from earlier days';

    public function handle(): int
    {
        $expired = Reservation::expireOverdue();       // FR-10, NFR-08
        $closed = Reservation::closePreviousDays();    // end of day

        $this->info("Expired: {$expired}, completed from earlier days: {$closed}");

        return self::SUCCESS;
    }
}