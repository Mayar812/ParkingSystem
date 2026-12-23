<?php

namespace Tests\Feature;

use App\Models\ParkingLot;
use App\Models\ParkingSpace;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

// Admin pages 6-10 (FR-12 to FR-16, NFR-05). Runs on MySQL (parking_system_test).
class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $student;
    private ParkingLot $lot;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->administrator()->create();
        $this->student = User::factory()->create();
        $this->lot = ParkingLot::create(['lot_name' => 'Lot A', 'campus' => 'Main Campus']);
    }

    private function space(string $number, bool $unavailable = false): ParkingSpace
    {
        return ParkingSpace::create(['space_number' => $number, 'lot_id' => $this->lot->lot_id, 'is_unavailable' => $unavailable]);
    }

    private function reserve(ParkingSpace $space, string $status = 'Confirmed', ?User $student = null, $at = null): Reservation
    {
        $at ??= now();

        return Reservation::create([
            'student_id' => ($student ?? $this->student)->user_id,
            'space_id' => $space->space_id,
            'reservation_date' => $at->toDateString(),
            'reserved_at' => $at,
            'status' => $status,
        ]);
    }

    // ---------- Access (NFR-05) ----------

    public function test_admin_login_goes_to_admin_dashboard(): void
    {
        $this->post('/login', ['email' => $this->admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_students_cannot_open_admin_pages(): void
    {
        foreach (['admin.dashboard', 'admin.reservations', 'admin.statistics', 'admin.spaces.create'] as $route) {
            $this->actingAs($this->student)->get(route($route))->assertForbidden();
        }
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_admin_pages_load(): void
    {
        $this->space('A-01');

        foreach (['admin.dashboard', 'admin.reservations', 'admin.statistics', 'admin.spaces.create'] as $route) {
            $this->actingAs($this->admin)->get(route($route))->assertOk();
        }
    }

    // ---------- Stat cards: availability is calculated ----------

    public function test_stat_cards_count_available_reserved_and_unavailable(): void
    {
        $this->space('A-01');
        $this->reserve($this->space('A-02'));
        $this->space('A-03', unavailable: true);

        $this->actingAs($this->admin)->get(route('admin.dashboard'))
            ->assertViewHas('stats', ['total' => 3, 'available' => 1, 'reserved' => 1, 'unavailable' => 1]);
    }

    // ---------- Add / edit (FR-12) ----------

    public function test_admin_adds_a_space(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.spaces.store'), ['space_number' => 'a-81', 'lot_id' => $this->lot->lot_id, 'is_unavailable' => 0])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('parking_spaces', ['space_number' => 'A-81', 'managed_by' => $this->admin->user_id]);
    }

    public function test_space_number_must_be_unique_and_well_formed(): void
    {
        $this->space('A-01');

        $this->actingAs($this->admin)
            ->post(route('admin.spaces.store'), ['space_number' => 'A-01', 'lot_id' => $this->lot->lot_id, 'is_unavailable' => 0])
            ->assertSessionHasErrors('space_number');

        $this->actingAs($this->admin)
            ->post(route('admin.spaces.store'), ['space_number' => 'hello', 'lot_id' => $this->lot->lot_id, 'is_unavailable' => 0])
            ->assertSessionHasErrors('space_number');
    }

    public function test_admin_edits_a_space(): void
    {
        $space = $this->space('A-01');

        $this->actingAs($this->admin)
            ->put(route('admin.spaces.update', $space), ['space_number' => 'A-02', 'lot_id' => $this->lot->lot_id, 'is_unavailable' => 1])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('parking_spaces', ['space_id' => $space->space_id, 'space_number' => 'A-02', 'is_unavailable' => true]);
    }

    // ---------- Change status (FR-14) ----------

    public function test_admin_toggles_space_status(): void
    {
        $space = $this->space('A-01');

        $this->actingAs($this->admin)->patch(route('admin.spaces.status', $space));
        $this->assertTrue($space->fresh()->is_unavailable);

        $this->actingAs($this->admin)->patch(route('admin.spaces.status', $space));
        $this->assertFalse($space->fresh()->is_unavailable);
    }

    public function test_reserved_space_cannot_be_marked_unavailable(): void
    {
        $space = $this->space('A-01');
        $this->reserve($space, 'Checked In');

        $this->actingAs($this->admin)->patch(route('admin.spaces.status', $space))->assertSessionHas('error');
        $this->assertFalse($space->fresh()->is_unavailable);
    }

    // ---------- Remove (FR-12, FR-13) ----------

    public function test_remove_deletes_blocks_or_disables_by_reservation_history(): void
    {
        $free = $this->space('A-01');
        $active = $this->space('A-02');
        $history = $this->space('A-03');
        $this->reserve($active, 'Confirmed');
        $this->reserve($history, 'Completed');

        $this->actingAs($this->admin)
            ->delete(route('admin.spaces.destroy'), ['ids' => [$free->space_id, $active->space_id, $history->space_id]])
            ->assertSessionHas('success')
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('parking_spaces', ['space_id' => $free->space_id]);       // removed
        $this->assertFalse($active->fresh()->is_unavailable);                                   // FR-13: untouched
        $this->assertTrue($history->fresh()->is_unavailable);                                   // kept, marked unavailable
    }

    public function test_remove_needs_a_selection(): void
    {
        $this->actingAs($this->admin)->delete(route('admin.spaces.destroy'))->assertSessionHasErrors('ids');
    }

    // ---------- Reservations tab (FR-15) ----------

    public function test_reservations_tab_shows_only_today(): void
    {
        $this->reserve($this->space('A-01'), 'Completed');
        $this->reserve($this->space('A-02'), 'Completed', at: now()->subDay());

        $this->actingAs($this->admin)->get(route('admin.reservations'))
            ->assertOk()
            ->assertSee('A-01')
            ->assertDontSee('A-02');
    }

    // ---------- Statistics (FR-16) ----------

    public function test_statistics_count_todays_reservations(): void
    {
        $this->reserve($this->space('A-01'), 'Completed');
        $this->reserve($this->space('A-02'), 'Expired');
        $this->reserve($this->space('A-03'), 'Checked In');

        $response = $this->actingAs($this->admin)->get(route('admin.statistics'))->assertOk();

        $response->assertViewHas('todayTotal', 3);
        $response->assertViewHas('checkInRate', 67);    // 2 checked in of 3 decided
    }

    // ---------- MySQL rules: expiry and double booking (FR-10, FR-06, FR-18) ----------

    public function test_unchecked_reservation_expires_after_15_minutes(): void
    {
        $reservation = $this->reserve($this->space('A-01'));

        $this->travel(16)->minutes();
        Artisan::call('reservations:expire');

        $this->assertSame('Expired', $reservation->fresh()->status);
    }

    public function test_checked_in_from_an_earlier_day_is_completed_but_today_is_kept(): void
    {
        $old = $this->reserve($this->space('A-01'), 'Checked In', at: now()->subDays(14));
        $today = $this->reserve($this->space('A-02'), 'Checked In', student: User::factory()->create());

        // Loading any admin page runs the clean-up, even without the scheduler
        $this->actingAs($this->admin)->get(route('admin.dashboard'))
            ->assertViewHas('stats', fn ($stats) => $stats['reserved'] === 1);

        $old->refresh();
        $this->assertSame('Completed', $old->status);
        $this->assertSame($old->reservation_date->toDateString() . ' 23:59:59', $old->checked_out_at->toDateTimeString());
        $this->assertSame('Checked In', $today->fresh()->status);
    }

    public function test_database_blocks_two_active_reservations_on_one_space(): void
    {
        $space = $this->space('A-01');
        $this->reserve($space);

        $this->expectException(\Illuminate\Database\UniqueConstraintViolationException::class);
        $this->reserve($space, student: User::factory()->create());
    }
}
