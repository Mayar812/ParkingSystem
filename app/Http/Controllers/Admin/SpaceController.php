<?php

namespace App\Http\Controllers\Admin;

use App\Models\ParkingLot;
use App\Models\ParkingSpace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

// Admin: manage parking spaces (FR-12, FR-13, FR-14)
class SpaceController extends AdminController
{
    // UI 07: Parking Spaces tab
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $lotId = $request->integer('lot') ?: null;
        $status = $request->query('status');

        $spaces = ParkingSpace::with('lot')
            ->withExists('activeReservation as is_reserved')
            ->when($search !== '', fn ($q) => $q->where('space_number', 'like', "%{$search}%"))
            ->when($lotId, fn ($q) => $q->where('lot_id', $lotId))
            ->when($status === 'Available', fn ($q) => $q->available())
            ->when($status === 'Reserved', fn ($q) => $q->reserved())
            ->when($status === 'Unavailable', fn ($q) => $q->where('is_unavailable', true))
            ->orderBy('space_number')
            ->paginate(20)
            ->withQueryString();

        return view('admin.spaces', [
            'stats' => $this->headerStats(),
            'spaces' => $spaces,
            'lots' => ParkingLot::orderBy('lot_name')->get(),
            'search' => $search,
            'lotId' => $lotId,
            'status' => $status,
        ]);
    }

    // Add Parking Space
    public function create()
    {
        return view('admin.space-form', [
            'space' => new ParkingSpace(['is_unavailable' => false]),
            'lots' => ParkingLot::orderBy('lot_name')->get(),
            'hasActive' => false,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $space = ParkingSpace::create($data + ['managed_by' => $request->user()->user_id]);

        return redirect()->route('admin.dashboard')
            ->with('success', "Space {$space->space_number} was added.");
    }

    // Edit Parking Space
    public function edit(ParkingSpace $space)
    {
        return view('admin.space-form', [
            'space' => $space,
            'lots' => ParkingLot::orderBy('lot_name')->get(),
            'hasActive' => $space->activeReservation()->exists(),
        ]);
    }

    public function update(Request $request, ParkingSpace $space)
    {
        $data = $this->validated($request, $space);

        // Don't take a space away from a student who has it right now
        if ($data['is_unavailable'] && ! $space->is_unavailable && $space->activeReservation()->exists()) {
            return back()->withInput()
                ->withErrors(['is_unavailable' => 'This space has an active reservation. Mark it unavailable after the student checks out.']);
        }

        $space->update($data + ['managed_by' => $request->user()->user_id]);

        return redirect()->route('admin.dashboard')
            ->with('success', "Space {$space->space_number} was updated.");
    }

    // FR-14: Change Status button (Available ⇄ Unavailable)
    public function toggleStatus(Request $request, ParkingSpace $space)
    {
        if (! $space->is_unavailable && $space->activeReservation()->exists()) {
            return back()->with('error', "Space {$space->space_number} has an active reservation and cannot be marked unavailable now.");
        }

        $space->update([
            'is_unavailable' => ! $space->is_unavailable,
            'managed_by' => $request->user()->user_id,
        ]);

        $state = $space->is_unavailable ? 'unavailable' : 'available';

        return back()->with('success', "Space {$space->space_number} is now {$state}.");
    }

    // FR-12, FR-13: remove the selected spaces
    public function destroy(Request $request)
    {
        $ids = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:parking_spaces,space_id'],
        ], ['ids.required' => 'Select at least one space to remove.'])['ids'];

        $removed = $blocked = $disabled = [];

        foreach ($ids as $id) {
            DB::transaction(function () use ($id, $request, &$removed, &$blocked, &$disabled) {
                // Lock the row so no one can reserve it while we decide
                $space = ParkingSpace::lockForUpdate()->find($id);

                if ($space->activeReservation()->exists()) {
                    $blocked[] = $space->space_number;                      // FR-13
                } elseif ($space->reservations()->exists()) {
                    // Past reservations keep their history (ON DELETE RESTRICT): mark unavailable instead
                    $space->update(['is_unavailable' => true, 'managed_by' => $request->user()->user_id]);
                    $disabled[] = $space->space_number;
                } else {
                    $space->delete();
                    $removed[] = $space->space_number;
                }
            });
        }

        $messages = [];
        if ($removed) {
            $messages[] = 'Removed: ' . implode(', ', $removed) . '.';
        }
        if ($disabled) {
            $messages[] = 'Marked unavailable (they have past reservations): ' . implode(', ', $disabled) . '.';
        }

        $redirect = redirect()->route('admin.dashboard', $request->only('search', 'lot', 'status'));
        if ($messages) {
            $redirect->with('success', implode(' ', $messages));
        }
        if ($blocked) {
            $redirect->with('error', 'Not removed, active reservation: ' . implode(', ', $blocked) . '.');
        }

        return $redirect;
    }

    private function validated(Request $request, ?ParkingSpace $space = null): array
    {
        $request->merge(['space_number' => strtoupper(trim((string) $request->input('space_number')))]);

        $data = $request->validate([
            'space_number' => [
                'required', 'max:10', 'regex:/^[A-Z]{1,3}-\d{1,4}$/',
                Rule::unique('parking_spaces', 'space_number')->ignore($space?->space_id, 'space_id'),
            ],
            'lot_id' => ['required', 'integer', 'exists:parking_lots,lot_id'],
            'is_unavailable' => ['required', 'boolean'],
        ], [
            'space_number.regex' => 'Use a letter, a dash and a number, for example A-01.',
            'space_number.unique' => 'This space number already exists.',
        ]);

        $data['is_unavailable'] = (bool) $data['is_unavailable'];

        return $data;
    }
}
