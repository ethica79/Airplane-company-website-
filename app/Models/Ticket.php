<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'reservation_id', 
        'flight_id',
        'return_flight_id',
        'passager_first_name', 
        'passager_last_name', 
        'passager_email'
    ];

    // Un ticket appartient a une resa
    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    // ticekt appartient a un vol
    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }
}
