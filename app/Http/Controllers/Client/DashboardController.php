<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Flight;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Afficher le tableau de bord du client
     */
    public function index()
    {
        $user = Auth::user();
        $reservations = Reservation::where('user_id', $user->id)
            ->with('tickets.flight')
            ->orderBy('created_at', 'desc')
            ->get();

        // Récuperatiioon des statistiques pour le tableau de bord
        $totalReservations = $reservations->count();
        $upcomingFlights = Ticket::whereHas('reservation', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->whereHas('flight', function($query) {
            $query->where('departure_time', '>', now());
        })
        ->with('flight', 'reservation')
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();
        
        return view('client.dashboard', compact(
            'user',
            'totalReservations',
            'upcomingFlights',
            'reservations'
        ));
    }

    /**
     * Afficheer la liste des réservations du client
     */
    public function reservations()
    {
        $user = Auth::user();
        $reservations = Reservation::where('user_id', $user->id)
            ->with('tickets.flight')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('client.reservations', compact('reservations'));
    }

    /**
     * Afficher les détails d'une réservation spécifique
     */
    public function showReservation($id)
    {
        $user = Auth::user();
        $reservation = Reservation::where('user_id', $user->id)
            ->with('tickets.flight.departAirport', 'tickets.flight.arrivalAirport')
            ->findOrFail($id);
            
        return view('client.reservation-details', compact('reservation'));
    }
}