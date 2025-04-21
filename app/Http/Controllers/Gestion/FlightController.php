<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Flight;
use App\Models\Airport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FlightController extends Controller
{
    /**
     * Affiche la liste des vols
     */
    public function index()
    {
        $flights = Flight::with('departAirport', 'arrivalAirport')->get();
        return view('gestion.flights.index', compact('flights'));
    }

    /**
     * Affiche le formulaire de création d'un vol
     */
    public function create()
    {
        $airports = Airport::all();
        return view('gestion.flights.create', compact('airports'));
    }

    /**
     * Enregistre un nouveau vol dans la base de données
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'flight_number' => 'required|string|unique:flights',
            'departure_airport_id' => 'required|exists:airports,id',
            'arrival_airport_id' => 'required|exists:airports,id|different:departure_airport_id',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
            'price' => 'required|numeric|min:0',
            'available_seats' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Flight::create($request->all());

        return redirect()->route('gestion.flights.index')->with('success', 'Vol ajouté avec succès');
    }

    /**
     * Affiche le formulaire d'édition d'un vol
     */
    public function edit($id)
    {
        $flight = Flight::findOrFail($id);
        $airports = Airport::all();
        return view('gestion.flights.edit', compact('flight', 'airports'));
    }

    /**
     * Met à jour un vol dans la base de données
     */
    public function update(Request $request, $id)
    {
        $flight = Flight::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'flight_number' => 'required|string|unique:flights,flight_number,' . $id,
            'departure_airport_id' => 'required|exists:airports,id',
            'arrival_airport_id' => 'required|exists:airports,id|different:departure_airport_id',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
            'price' => 'required|numeric|min:0',
            'available_seats' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $flight->update($request->all());

        return redirect()->route('gestion.flights.index')->with('success', 'Vol mis à jour avec succès');
    }

    /**
     * Supprime un vol de la base de données
     */
    public function destroy($id)
    {
        $flight = Flight::findOrFail($id);
        
        // Vérifier si le vol a des réservations avant de le supprimer
        if ($flight->tickets()->count() > 0) {
            return redirect()->route('gestion.flights.index')->with('error', 'Ce vol ne peut pas être supprimé car il a des réservations associées.');
        }
        
        $flight->delete();

        return redirect()->route('gestion.flights.index')->with('success', 'Vol supprimé avec succès');
    }
}