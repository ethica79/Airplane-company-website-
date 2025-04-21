<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Ticket;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    /**
     * Affiche la liste des réservations
     */
    public function index()
    {
        $reservations = Reservation::with('user', 'tickets')->orderBy('created_at', 'desc')->get();
        return view('gestion.reservations.index', compact('reservations'));
    }

    /**
     * Affiche les détails d'une réservation spécifique
     */
    public function show($id)
    {
        $reservation = Reservation::with('user', 'tickets.flight')->findOrFail($id);
        return view('gestion.reservations.show', compact('reservation'));
    }
    
    /**
     * Annule une réservation
     */
    public function destroy($id)
    {
        $reservation = Reservation::findOrFail($id);
        
        // Commencer une transaction pour s'assurer que toutes les opérations sont effectuées correctement
        \DB::beginTransaction();
        
        try {
            // Mettre à jour le nombre de sièges disponibles pour chaque vol
            foreach ($reservation->tickets as $ticket) {
                $flight = $ticket->flight;
                $flight->available_seats += 1;
                $flight->save();
            }
            
            // Supprimer la réservation (les tickets seront supprimés en cascade)
            $reservation->delete();
            
            \DB::commit();
            
            return redirect()->route('gestion.reservations.index')->with('success', 'Réservation annulée avec succès.');
        } catch (\Exception $e) {
            \DB::rollBack();
            return redirect()->route('gestion.reservations.index')->with('error', 'Une erreur est survenue lors de l\'annulation de la réservation: ' . $e->getMessage());
        }
    }
}