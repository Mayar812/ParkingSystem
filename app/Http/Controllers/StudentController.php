<?php

namespace App\Http\Controllers;

use App\Models\ParkingLot;
use App\Models\ParkingSpace;
use App\Models\Reservation;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    private const ACTIVE = ['Confirmed', 'Checked In'];

    public function __construct()
    {
        // Same clean-up as the admin pages, so a reservation from an earlier day never blocks a student
        Reservation::tidyUp();
    }

    // Student dashboard: today's overview (FR-02, FR-07, FR-09)
    public function dashboard(Request $request)
    {
        $user = $request->user();

        $availableCount = ParkingSpace::where('is_unavailable', false)
            ->whereDoesntHave('reservations', fn ($q) => $q->whereIn('status', self::ACTIVE))
            ->count();

        $reservation = Reservation::with('space')
            ->where('student_id', $user->user_id)
            ->whereIn('status', self::ACTIVE)
            ->first();

        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good Morning' : ($hour < 18 ? 'Good Afternoon' : 'Good Evening');
        $firstName = explode(' ', $user->full_name)[0];

        return view('student.dashboard', compact('user', 'availableCount', 'reservation', 'greeting', 'firstName'));
    }

    // Find Parking: lots with today's availability, campus filter and search (FR-02, FR-03)
    public function findParking(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $campus = $request->query('campus');
        $campuses = ['North Campus', 'South Campus', 'Main Campus'];

        $lots = ParkingLot::query()
            ->when($campus, fn ($q) => $q->where('campus', $campus))
            ->withCount('spaces as total')
            ->withCount(['spaces as available' => function ($q) {
                $q->where('is_unavailable', false)
                  ->whereDoesntHave('reservations', fn ($r) => $r->whereIn('status', self::ACTIVE));
            }])
            ->orderBy('lot_name')
            ->get();

        $spaces = collect();

        if ($search !== '') {
            $spaces = ParkingSpace::with('lot')
                ->withExists(['reservations as is_reserved' => fn ($q) => $q->whereIn('status', self::ACTIVE)])
                ->where(function ($q) use ($search) {
                    $q->where('space_number', 'like', "%{$search}%")
                      ->orWhereHas('lot', fn ($l) => $l->where('lot_name', 'like', "%{$search}%"));
                })
                ->when($campus, fn ($q) => $q->whereHas('lot', fn ($l) => $l->where('campus', $campus)))
                ->orderBy('space_number')
                ->get()
                ->each(function ($space) {
                    $space->status = $space->is_unavailable ? 'Unavailable'
                        : ($space->is_reserved ? 'Reserved' : 'Available');
                });
        }

        return view('student.find-parking', compact('lots', 'spaces', 'search', 'campus', 'campuses'));
    }
}