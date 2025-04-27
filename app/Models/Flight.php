<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flight extends Model
{
    protected $fillable = [
        'departure_airport_id',
        'arrival_airport_id',
        'departure_time',
        'arrival_time',
        'available_seats',
        'price',
        'flight_number',
    ];
    public function departAirport(){
        return $this->belongsTo(Airport::class, 'departure_airport_id');
    }
    public function arrivalAirport(){
        return $this->belongsTo(Airport::class, 'arrival_airport_id');
    }
    public function tickets(){
        return $this->hasMany(Ticket::class);
    }
    public function reservations(){
        return $this->hasMany(Reservation::class);
    }
    public function Search($query, $departureAirportId, $arrivalAirportId, $departureDate)
    {
        return $query->where('departure_airport_id', $departureAirportId)
            ->where('arrival_airport_id', $arrivalAirportId)
            ->whereDate('departure_time', $departureDate);
    }
    public function SearchReturn($query, $arrivalAirportId, $departureAirportId, $returnDate)
    {
        return $query->where('departure_airport_id', $arrivalAirportId)
            ->where('arrival_airport_id', $departureAirportId)
            ->whereDate('departure_time', $returnDate);
    }
    
    //places disponible + places réservé
    public function getTotalSeatsAttribute()
    {
        return $this->available_seats + $this->tickets()->count();
    }
}
