<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use App\Models\Airport;
use Illuminate\Http\Request;

class FlightController extends Controller
{
    public function index(Request $request)
    {
        // Récupéreer tous les aéroports pour les filtres
        $airports = Airport::all();
        
        // Filtrer par date, aéroport, etc.
        $query = Flight::with(['departAirport', 'arrivalAirport']);

        if ($request->filled('departure_date')) {
            $query->whereDate('departure_time', $request->departure_date);
        }
        if ($request->filled('departure_airport')) {
            $query->where('departure_airport_id', $request->departure_airport);
        }
        if ($request->filled('arrival_airport')) {
            $query->where('arrival_airport_id', $request->arrival_airport);
        }
        if ($request->filled('flight_number')) {
            $query->where('flight_number', 'like', '%' . $request->flight_number . '%');
        }
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }
        if ($request->filled('available_seats')) {
            $query->where('available_seats', '>=', $request->available_seats);
        }

        $flights = $query->orderBy('departure_time')->get();

        return view('flights.index', compact('flights', 'airports'));
    }
}
