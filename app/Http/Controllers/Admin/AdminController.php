<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ParkingSpace;
use App\Models\Reservation;

// Shared by every admin tab: the 4 stat cards at the top of UI 07
abstract class AdminController extends Controller
{
    public function __construct()
    {
        // The scheduler may not be running on a local machine: expire overdue reservations
        // and complete Checked In ones from earlier days first
        Reservation::tidyUp();
    }

    protected function headerStats(): array
    {
        return [
            'total' => ParkingSpace::count(),
            'available' => ParkingSpace::available()->count(),
            'reserved' => ParkingSpace::reserved()->count(),
            'unavailable' => ParkingSpace::where('is_unavailable', true)->count(),
        ];
    }
}
