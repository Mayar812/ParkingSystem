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
}