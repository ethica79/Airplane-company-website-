<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'user_id', 
        'first_name', 
        'last_name', 
        'email',
        'phone',
        'reserved_at'
    ];

    // Une réservation appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Une réservation peut avoir plusieurs tickets (passagers)
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
