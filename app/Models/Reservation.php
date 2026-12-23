<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $primaryKey = 'reservation_id';

    public $timestamps = false;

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

    // FR-10: Confirmed reservations not checked in within 15 minutes become Expired
    public static function expireOverdue(): int
    {
        return static::where('status', 'Confirmed')
            ->where('check_in_deadline', '<', now())
            ->update(['status' => 'Expired']);
    }

    // End of day: checked-in reservations from earlier days become Completed
    public static function closePreviousDays(): int
    {
        return static::where('status', 'Checked In')
            ->where('reservation_date', '<', today())
            ->update(['status' => 'Completed', 'checked_out_at' => now()]);
    }
}