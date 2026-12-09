<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParkingLot extends Model
{
    protected $primaryKey = 'lot_id';

    public $timestamps = false;

    protected $fillable = ['lot_name', 'campus', 'description'];

    public function spaces()
    {
        return $this->hasMany(ParkingSpace::class, 'lot_id', 'lot_id');
    }
}