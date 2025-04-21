<?php

namespace App\Http\Controllers;

use App\Models\Airport;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Récupérer tous les aéroports pour le formulaire de recherche
        $airports = Airport::all();
        
        return view('home', compact('airports'));
    }
}
