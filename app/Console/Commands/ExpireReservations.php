<?php

namespace App\Console\Commands;

use App\Models\Reservation;
use Illuminate\Console\Command;

// FR-10, NFR-08: Confirmed reservations past their check-in deadline become Expired
class ExpireReservations extends Command
{
    protected $signature = 'reservations:expire';

    protected $description = 'Expire reservations that were not checked in within 15 minutes';

    public function handle(): int
    {
        $count = Reservation::expireOverdue();
        $this->info("{$count} reservation(s) expired.");

        return self::SUCCESS;
    }
}
