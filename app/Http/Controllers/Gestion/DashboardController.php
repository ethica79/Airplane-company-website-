<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Flight;
use App\Models\Reservation;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Afficher le tableau de bord d'administration
     */
    public function index()
    {
        // Récupérer des statistiques pour le tableau de bord
        $totalVols = Flight::count();
        $totalReservations = Reservation::count();
        $totalUtilisateurs = User::count();
        $volsRecents = Flight::orderBy('created_at', 'desc')->take(5)->get();
        $reservationsRecentes = Reservation::with('user')->orderBy('created_at', 'desc')->take(5)->get();
        
        return view('gestion.dashboard', compact(
            'totalVols', 
            'totalReservations', 
            'totalUtilisateurs', 
            'volsRecents', 
            'reservationsRecentes'
        ));
    }
}