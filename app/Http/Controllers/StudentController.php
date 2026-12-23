<?php

namespace App\Http\Controllers;

use App\Models\ParkingLot;
use App\Models\ParkingSpace;
use App\Models\Reservation;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudentController extends Controller
{
    private const ACTIVE = ['Confirmed', 'Checked In'];

    // Run the expiry rules before showing data, so pages are correct even if the scheduler is not running
    private function refreshStatuses(): void
    {
        Reservation::expireOverdue();
        Reservation::closePreviousDays();
    }

    private function activeReservation($user)
    {
        return Reservation::with('space.lot')
            ->where('student_id', $user->user_id)
            ->whereIn('status', self::ACTIVE)
            ->first();
    }

    // Only the owner can change a reservation (NFR-04)
    private function authorizeOwner(Request $request, Reservation $reservation): void
    {
        abort_unless((int) $reservation->student_id === (int) $request->user()->user_id, 403);
    }

    // ---------- UI 02: Dashboard (FR-02, FR-07, FR-09) ----------
    public function dashboard(Request $request)
    {
        $this->refreshStatuses();
        $user = $request->user();

        $availableCount = ParkingSpace::where('is_unavailable', false)
            ->whereDoesntHave('reservations', fn ($q) => $q->whereIn('status', self::ACTIVE))
            ->count();

        $reservation = $this->activeReservation($user);

        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good Morning' : ($hour < 18 ? 'Good Afternoon' : 'Good Evening');
        $firstName = explode(' ', $user->full_name)[0];

        return view('student.dashboard', compact('user', 'availableCount', 'reservation', 'greeting', 'firstName'));
    }

    // ---------- UI 03: Find Parking (FR-02, FR-03) ----------
    public function findParking(Request $request)
    {
        $this->refreshStatuses();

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
            $plain = str_replace('-', '', $search);   // "C18" also finds "C-18"

            $spaces = ParkingSpace::with('lot')
                ->withExists(['reservations as is_reserved' => fn ($q) => $q->whereIn('status', self::ACTIVE)])
                ->where(function ($q) use ($search, $plain) {
                    $q->whereRaw("REPLACE(space_number, '-', '') LIKE ?", ["%{$plain}%"])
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

    // ---------- UI 04: Reserve Parking Space page ----------
    public function reservePage(Request $request)
    {
        $this->refreshStatuses();
        $user = $request->user();

        $active = $this->activeReservation($user);   // FR-18: only one at a time
        $lots = ParkingLot::orderBy('lot_name')->get();

        $chosen = $request->filled('space') ? ParkingSpace::with('lot')->find($request->query('space')) : null;
        $lotId = (int) ($request->query('lot') ?: ($chosen?->lot_id ?: $lots->first()?->lot_id));

        // Available spaces in the chosen lot (FR-02)
        $spaces = ParkingSpace::with('lot')
            ->where('lot_id', $lotId)
            ->where('is_unavailable', false)
            ->whereDoesntHave('reservations', fn ($q) => $q->whereIn('status', self::ACTIVE))
            ->orderBy('space_number')
            ->get();

        // If no space chosen, or it is in another lot, pick the first available one
        $selected = ($chosen && (int) $chosen->lot_id === $lotId) ? $chosen : $spaces->first();

        $status = 'Available';
        if ($selected) {
            if ($selected->is_unavailable) {
                $status = 'Unavailable';
            } elseif ($selected->reservations()->whereIn('status', self::ACTIVE)->exists()) {
                $status = 'Reserved';
            }
        }

        return view('student.reserve', compact('active', 'lots', 'lotId', 'spaces', 'selected', 'status'));
    }

    // ---------- Reserve: save the reservation (FR-04, FR-05, FR-06, FR-11, FR-18, NFR-06) ----------
    public function reserve(Request $request)
    {
        $data = $request->validate([
            'space_id' => ['required', 'integer', 'exists:parking_spaces,space_id'],
        ]);

        $this->refreshStatuses();
        $user = $request->user();

        if ($this->activeReservation($user)) {
            return back()->withErrors(['space_id' => 'You already have an active reservation. Check out or cancel it first.']);
        }

        try {
            DB::transaction(function () use ($data, $user) {
                // Lock the space row so two requests cannot pass the checks at the same time
                $space = ParkingSpace::whereKey($data['space_id'])->lockForUpdate()->firstOrFail();

                if ($space->is_unavailable) {
                    throw ValidationException::withMessages(['space_id' => 'This space is under maintenance. Please choose another space.']);
                }

                Reservation::create([
                    'student_id' => $user->user_id,
                    'space_id' => $space->space_id,
                    'reservation_date' => now()->toDateString(),   // FR-04: today only
                    'reserved_at' => now(),                         // FR-05, NFR-07: server time
                    'status' => 'Confirmed',
                ]);
            });
        } catch (QueryException $e) {
            // 1062 = duplicate key: the UNIQUE active_space / active_student columns refused it
            if (($e->errorInfo[1] ?? null) === 1062) {
                $message = str_contains($e->getMessage(), 'active_student')
                    ? 'You already have an active reservation. Check out or cancel it first.'
                    : 'Sorry, this space was just reserved by another student. Please choose another space.';

                return back()->withErrors(['space_id' => $message]);
            }
            throw $e;
        }

        return redirect()->route('student.reservation')
            ->with('success', 'Your reservation is confirmed. Check in within 15 minutes.');
    }

    // ---------- UI 05 / 05b: My Reservation (FR-07, FR-09, FR-11) ----------
    public function myReservation(Request $request)
    {
        $this->refreshStatuses();
        $user = $request->user();

        $reservation = $this->activeReservation($user);

        // Seconds left to check in, counted on the server (NFR-07)
        $secondsLeft = ($reservation && $reservation->status === 'Confirmed')
            ? max(0, (int) now()->diffInSeconds($reservation->check_in_deadline, false))
            : 0;

        // If there is no active reservation, show what happened to today's last one
        $last = $reservation ? null : Reservation::with('space')
            ->where('student_id', $user->user_id)
            ->whereDate('reservation_date', today())
            ->orderByDesc('reserved_at')
            ->first();

        return view('student.my-reservation', compact('reservation', 'secondsLeft', 'last'));
    }

    // ---------- Check in within 15 minutes (FR-09) ----------
    public function checkIn(Request $request, Reservation $reservation)
    {
        $this->authorizeOwner($request, $reservation);
        $this->refreshStatuses();
        $reservation->refresh();

        if ($reservation->status === 'Expired') {
            return back()->withErrors(['reservation' => 'Too late: the 15 minutes passed and the reservation expired.']);
        }
        if ($reservation->status !== 'Confirmed') {
            return back()->withErrors(['reservation' => 'This reservation cannot be checked in.']);
        }

        $reservation->update(['status' => 'Checked In', 'checked_in_at' => now()]);

        return back()->with('success', 'You are checked in. Remember to check out when you leave.');
    }

    // ---------- Check out (FR-17) ----------
    public function checkOut(Request $request, Reservation $reservation)
    {
        $this->authorizeOwner($request, $reservation);
        $this->refreshStatuses();
        $reservation->refresh();

        if ($reservation->status !== 'Checked In') {
            return back()->withErrors(['reservation' => 'You can only check out after checking in.']);
        }

        $reservation->update(['status' => 'Completed', 'checked_out_at' => now()]);

        return back()->with('success', 'You checked out. The space is free again, and you can make a new reservation.');
    }

    // ---------- Cancel (FR-08) ----------
    public function cancel(Request $request, Reservation $reservation)
    {
        $this->authorizeOwner($request, $reservation);
        $this->refreshStatuses();      // past the 15 minutes it is Expired, not Cancelled
        $reservation->refresh();

        if ($reservation->status === 'Expired') {
            return back()->withErrors(['reservation' => 'This reservation already expired, so there is nothing to cancel.']);
        }
        if ($reservation->status !== 'Confirmed') {
            return back()->withErrors(['reservation' => 'Only a confirmed reservation can be cancelled.']);
        }

        $reservation->update(['status' => 'Cancelled', 'cancelled_at' => now()]);

        return back()->with('success', 'Your reservation was cancelled. The space is free again.');
    }

    // ---------- Profile ----------
    public function profile(Request $request)
    {
        $user = $request->user();

        $counts = [
            'total' => $user->reservations()->count(),
            'completed' => $user->reservations()->where('status', 'Completed')->count(),
            'expired' => $user->reservations()->where('status', 'Expired')->count(),
        ];

        return view('student.profile', compact('user', 'counts'));
    }
}