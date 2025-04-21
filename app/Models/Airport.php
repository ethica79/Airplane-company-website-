<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Airport extends Model
{
    protected $fillable = [
        'name', 'code'
    ];
    //relation avec les vols au départ
    public function departureFlights(){
        return $this->hasMany(Flight::class, 'departure_airport_id');
    }
    //relation avec les vols à l'arrivee
    public function arrivalFlights(){
        return $this->hasMany(Flight::class, 'arrival_airport_id');
    }
}
