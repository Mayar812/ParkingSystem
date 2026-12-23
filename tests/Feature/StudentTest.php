<?php

namespace Tests\Feature;

use App\Models\ParkingLot;
use App\Models\ParkingSpace;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Student pages 4-5 (FR-04 to FR-11, FR-17, FR-18, NFR-04, NFR-06). Runs on MySQL (parking_system_test).
class StudentTest extends TestCase
{
    use RefreshDatabase;

    private User $student;
    private ParkingLot $lot;

    protected function setUp(): void
    {
        parent::setUp();

        $this->student = User::factory()->create();
        $this->lot = ParkingLot::create(['lot_name' => 'Lot A', 'campus' => 'Main Campus']);
    }

    private function space(string $number, bool $unavailable = false): ParkingSpace
    {
        return ParkingSpace::create(['space_number' => $number, 'lot_id' => $this->lot->lot_id, 'is_unavailable' => $unavailable]);
    }

    private function reserveAs(User $student, ParkingSpace $space)
    {
        return $this->actingAs($student)
            ->from(route('student.reserve'))
            ->post(route('student.reserve.store'), ['space_id' => $space->space_id]);
    }

    private function myReservation(?User $student = null): ?Reservation
    {
        return Reservation::where('student_id', ($student ?? $this->student)->user_id)->latest('reservation_id')->first();
    }

    // ---------- Pages and access ----------

    public function test_student_pages_load(): void
    {
        $this->space('A-01');

        foreach (['student.dashboard', 'student.find-parking', 'student.reserve', 'student.reservation', 'student.profile'] as $route) {
            $this->actingAs($this->student)->get(route($route))->assertOk();
        }
    }

    public function test_admins_cannot_open_student_pages(): void
    {
        $admin = User::factory()->administrator()->create();

        $this->actingAs($admin)->get(route('student.reserve'))->assertForbidden();
    }

    // ---------- Reserve (FR-04, FR-05, FR-06, FR-18) ----------

    public function test_student_reserves_an_available_space_for_today(): void
    {
        $this->freezeSecond();
        $space = $this->space('A-01');

        $this->reserveAs($this->student, $space)->assertRedirect(route('student.reservation'));

        $reservation = $this->myReservation();
        $this->assertSame('Confirmed', $reservation->status);
        $this->assertSame(today()->toDateString(), $reservation->reservation_date->toDateString());
        $this->assertEquals(now(), $reservation->reserved_at);                            // FR-05: server time
        $this->assertEquals(now()->addMinutes(15), $reservation->fresh()->check_in_deadline);
    }

    public function test_student_cannot_hold_two_active_reservations(): void
    {
        $this->reserveAs($this->student, $this->space('A-01'));

        $this->reserveAs($this->student, $this->space('A-02'))->assertSessionHasErrors('space_id');
        $this->assertSame(1, Reservation::count());
    }

    public function test_a_reserved_space_cannot_be_reserved_again(): void
    {
        $space = $this->space('A-01');
        $this->reserveAs($this->student, $space);

        $this->reserveAs(User::factory()->create(), $space)->assertSessionHasErrors('space_id');
        $this->assertSame(1, Reservation::count());
    }

    public function test_an_unavailable_space_cannot_be_reserved(): void
    {
        $this->reserveAs($this->student, $this->space('A-01', unavailable: true))->assertSessionHasErrors('space_id');
        $this->assertSame(0, Reservation::count());
    }

    // ---------- Check in (FR-09, FR-10) ----------

    public function test_student_checks_in_within_15_minutes(): void
    {
        $this->reserveAs($this->student, $this->space('A-01'));
        $reservation = $this->myReservation();

        $this->travel(10)->minutes();
        $this->actingAs($this->student)->post(route('student.check-in', $reservation));

        $this->assertSame('Checked In', $reservation->fresh()->status);
        $this->assertNotNull($reservation->fresh()->checked_in_at);
    }

    public function test_check_in_after_15_minutes_fails_and_reservation_expires(): void
    {
        $space = $this->space('A-01');
        $this->reserveAs($this->student, $space);
        $reservation = $this->myReservation();

        $this->travel(16)->minutes();
        $this->actingAs($this->student)->from(route('student.reservation'))
            ->post(route('student.check-in', $reservation))
            ->assertSessionHasErrors('reservation');

        $this->assertSame('Expired', $reservation->fresh()->status);
        $this->assertTrue(ParkingSpace::available()->whereKey($space->space_id)->exists());   // NFR-08: space is free
    }

    // ---------- Cancel (FR-08) ----------

    public function test_student_cancels_a_confirmed_reservation(): void
    {
        $this->reserveAs($this->student, $this->space('A-01'));
        $reservation = $this->myReservation();

        $this->actingAs($this->student)->post(route('student.cancel', $reservation));

        $this->assertSame('Cancelled', $reservation->fresh()->status);
        $this->assertNotNull($reservation->fresh()->cancelled_at);
    }

    public function test_cancel_after_15_minutes_leaves_it_expired(): void
    {
        $this->reserveAs($this->student, $this->space('A-01'));
        $reservation = $this->myReservation();

        $this->travel(16)->minutes();
        $this->actingAs($this->student)->from(route('student.reservation'))
            ->post(route('student.cancel', $reservation))
            ->assertSessionHasErrors('reservation');

        $this->assertSame('Expired', $reservation->fresh()->status);
    }

    // ---------- Check out (FR-17) ----------

    public function test_check_out_completes_and_frees_the_space(): void
    {
        $space = $this->space('A-01');
        $this->reserveAs($this->student, $space);
        $reservation = $this->myReservation();
        $this->actingAs($this->student)->post(route('student.check-in', $reservation));

        $this->actingAs($this->student)->post(route('student.check-out', $reservation));

        $this->assertSame('Completed', $reservation->fresh()->status);
        $this->assertNotNull($reservation->fresh()->checked_out_at);
        $this->assertTrue(ParkingSpace::available()->whereKey($space->space_id)->exists());

        // FR-18: after checking out the student can reserve again
        $this->reserveAs($this->student, $this->space('A-02'))->assertSessionHasNoErrors();
    }

    public function test_cannot_check_out_before_checking_in(): void
    {
        $this->reserveAs($this->student, $this->space('A-01'));
        $reservation = $this->myReservation();

        $this->actingAs($this->student)->from(route('student.reservation'))
            ->post(route('student.check-out', $reservation))
            ->assertSessionHasErrors('reservation');

        $this->assertSame('Confirmed', $reservation->fresh()->status);
    }

    // ---------- Own reservations only (NFR-04) ----------

    public function test_students_cannot_change_another_students_reservation(): void
    {
        $this->reserveAs($this->student, $this->space('A-01'));
        $reservation = $this->myReservation();
        $other = User::factory()->create();

        $this->actingAs($other)->post(route('student.cancel', $reservation))->assertForbidden();
        $this->actingAs($other)->post(route('student.check-in', $reservation))->assertForbidden();
        $this->actingAs($other)->post(route('student.check-out', $reservation))->assertForbidden();

        $this->assertSame('Confirmed', $reservation->fresh()->status);
    }

    public function test_my_reservation_shows_only_my_own(): void
    {
        $this->reserveAs($this->student, $this->space('A-01'));

        $this->actingAs(User::factory()->create())->get(route('student.reservation'))
            ->assertOk()
            ->assertSee('No reservation today')
            ->assertDontSee('A-01');
    }
}
