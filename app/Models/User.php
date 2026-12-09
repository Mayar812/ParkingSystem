<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $primaryKey = 'user_id';

    const UPDATED_AT = null;

    protected $fillable = ['full_name', 'email', 'password_hash', 'role'];

    protected $hidden = ['password_hash'];

    // Our password column is password_hash (NFR-03)
    public function getAuthPasswordName()
    {
        return 'password_hash';
    }

    // No "remember me" column
    public function getRememberTokenName()
    {
        return null;
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'student_id', 'user_id');
    }
}