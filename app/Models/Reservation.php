<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Reservation extends Model
{
    protected $primaryKey = 'reservation_id';

    public $timestamps = false;

    // A reservation holds its space while it is Confirmed or Checked In
    public const ACTIVE = ['Confirmed', 'Checked In'];

    public const STATUSES = ['Confirmed', 'Checked In', 'Completed', 'Cancelled', 'Expired'];

    protected $fillable = [
        'student_id', 'space_id', 'reservation_date', 'reserved_at',
        'checked_in_at', 'checked_out_at', 'cancelled_at', 'status',
    ];

    protected $casts = [
        'reservation_date' => 'date',
        'reserved_at' => 'datetime',
        'check_in_deadline' => 'datetime',
        'checked_in_at' => 'datetime',
        'checked_out_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id', 'user_id');
    }

    public function space()
    {
        return $this->belongsTo(ParkingSpace::class, 'space_id', 'space_id');
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', self::ACTIVE);
    }

    public function scopeToday($query)
    {
        return $query->where('reservation_date', today()->toDateString());
    }

    // FR-10, NFR-08: Confirmed and past the deadline become Expired (server time). Returns the number expired.
    public static function expireOverdue(): int
    {
        return static::where('status', 'Confirmed')
            ->where('check_in_deadline', '<', now())
            ->update(['status' => 'Expired']);
    }

    // Reservations are for one day only: anyone still Checked In from an earlier day is
    // checked out at the end of that day (23:59:59). Today's parked cars are not touched.
    public static function completeCheckedIn(): int
    {
        return static::where('status', 'Checked In')
            ->where('reservation_date', '<', today()->toDateString())
            ->update([
                'status' => 'Completed',
                'checked_out_at' => DB::raw("TIMESTAMP(reservation_date, '23:59:59')"),
            ]);
    }

    // Run both clean-ups. Called on every admin and student page, so the data is right
    // even when the scheduler (`php artisan schedule:work`) is not running.
    public static function tidyUp(): void
    {
        static::expireOverdue();
        static::completeCheckedIn();
    }
}
