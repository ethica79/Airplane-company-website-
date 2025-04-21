<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use Illuminate\Http\Request;

class PanierController extends Controller
{
    public function add(Request $request)
    {
        $flightId = $request->input('flight_id');
        $quantity = $request->input('quantity', 1);
        
        // Vérifier si le vol existe
        $flight = Flight::find($flightId);
        if (!$flight) {
            return redirect()->back()->with('error', 'Vol non trouvé.');
        }
        
        // Récupérer le panier existant ou initialiser un nouveau
        $cart = session()->get('cart', []);
        
        // Si le vol existe déjà dans le panier, incrémenter le nombre de passagers
        if (isset($cart[$flightId])) {
            $cart[$flightId]['quantity'] += $quantity;
        } else {
            // Sinon, ajouter le vol avec les informations nécessaires
            $cart[$flightId] = [
                'flight_id' => $flightId,
                'departure' => $flight->departure_airport_id,
                'arrival' => $flight->arrival_airport_id,
                'date' => $flight->departure_time,
                'price' => $flight->price,
                'quantity' => $quantity
            ];
        }
        
        // Mettre à jour la session
        session()->put('cart', $cart);
        
        return redirect()->route('panier.view')->with('success', 'Vol ajouté au panier.');
    }

    public function view()
    {
        $cart = session()->get('cart', []);
        
        // Calculer le total du panier
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        // Récupérer les détails complets des vols dans le panier
        $flights = [];
        foreach ($cart as $key => $item) {
            $flight = Flight::with(['departureAirport', 'arrivalAirport'])->find($item['flight_id']);
            if ($flight) {
                $flights[$key] = $flight;
            }
        }
        
        return view('panier.index', compact('cart', 'total', 'flights'));
    }
    
    public function remove($flightId)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$flightId])) {
            unset($cart[$flightId]);
            session()->put('cart', $cart);
            return redirect()->route('panier.view')->with('success', 'Vol retiré du panier.');
        }
        
        return redirect()->route('panier.view')->with('error', 'Vol non trouvé dans le panier.');
    }
    
    public function update(Request $request, $flightId)
    {
        $cart = session()->get('cart', []);
        $quantity = $request->input('quantity');
        
        if (isset($cart[$flightId])) {
            $cart[$flightId]['quantity'] = max(1, $quantity);
            session()->put('cart', $cart);
            return redirect()->route('panier.view')->with('success', 'Panier mis à jour.');
        }
        
        return redirect()->route('panier.view')->with('error', 'Vol non trouvé dans le panier.');
    }
}
