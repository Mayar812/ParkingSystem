<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParkingSpace extends Model
{
    protected $primaryKey = 'space_id';

    protected $fillable = ['space_number', 'lot_id', 'is_unavailable', 'managed_by'];

    protected $casts = ['is_unavailable' => 'boolean'];

    public function lot()
    {
        return $this->belongsTo(ParkingLot::class, 'lot_id', 'lot_id');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'space_id', 'space_id');
    }

    public function activeReservation()
    {
        return $this->hasOne(Reservation::class, 'space_id', 'space_id')->whereIn('status', Reservation::ACTIVE);
    }

    // Availability is calculated, never stored
    public function scopeAvailable($query)
    {
        return $query->where('is_unavailable', false)->whereDoesntHave('activeReservation');
    }

    public function scopeReserved($query)
    {
        return $query->whereHas('activeReservation');
    }
}
