<?php

namespace App\Http\Controllers\Admin;

use App\Models\ParkingLot;
use App\Models\ParkingSpace;
use App\Models\Reservation;
use Illuminate\Http\Request;

// Admin: today's reservations (FR-15) and statistics (FR-16)
class ReservationController extends AdminController
{
    // Reservations tab
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = in_array($request->query('status'), Reservation::STATUSES, true) ? $request->query('status') : null;

        $counts = Reservation::today()
            ->selectRaw('status, COUNT(*) as n')
            ->groupBy('status')
            ->pluck('n', 'status');

        $reservations = Reservation::today()
            ->with(['student', 'space.lot'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->whereHas('student', fn ($s) => $s->where('full_name', 'like', "%{$search}%")
                                                         ->orWhere('email', 'like', "%{$search}%"))
                      ->orWhereHas('space', fn ($s) => $s->where('space_number', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('reserved_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.reservations', [
            'stats' => $this->headerStats(),
            'reservations' => $reservations,
            'counts' => $counts,
            'search' => $search,
            'status' => $status,
        ]);
    }

    // Parking Statistics tab
    public function statistics()
    {
        $today = Reservation::today()->get(['reservation_id', 'status', 'reserved_at']);
        $byStatus = collect(Reservation::STATUSES)->mapWithKeys(fn ($s) => [$s => $today->where('status', $s)->count()]);

        // Check-in rate: of the reservations whose 15 minutes are over, how many checked in
        $checkedIn = $byStatus['Checked In'] + $byStatus['Completed'];
        $decided = $checkedIn + $byStatus['Expired'];
        $checkInRate = $decided ? round($checkedIn / $decided * 100) : null;

        // Reservations per hour, from 7:00 to 19:00 (wider if there were bookings outside those hours)
        $hours = $today->groupBy(fn ($r) => $r->reserved_at->hour)->map->count();
        $from = min(7, $hours->keys()->min() ?? 7);
        $to = max(19, $hours->keys()->max() ?? 19);
        $perHour = collect(range($from, $to))->mapWithKeys(fn ($h) => [$h => $hours->get($h, 0)]);

        // Each lot right now
        $lots = ParkingLot::orderBy('lot_name')
            ->withCount('spaces as total')
            ->withCount(['spaces as available' => fn ($q) => $q->available()])
            ->withCount(['spaces as reserved' => fn ($q) => $q->reserved()])
            ->withCount(['spaces as unavailable' => fn ($q) => $q->where('is_unavailable', true)])
            ->get();

        $stats = $this->headerStats();
        $usable = $stats['total'] - $stats['unavailable'];
        $occupancy = $usable ? round($stats['reserved'] / $usable * 100) : 0;

        return view('admin.statistics', [
            'stats' => $stats,
            'todayTotal' => $today->count(),
            'byStatus' => $byStatus,
            'checkInRate' => $checkInRate,
            'perHour' => $perHour,
            'lots' => $lots,
            'occupancy' => $occupancy,
        ]);
    }
}
