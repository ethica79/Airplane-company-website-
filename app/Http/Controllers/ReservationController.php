<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use App\Models\Reservation;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ReservationController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('flights.index')->with('error', 'Votre panier est vide.');
        }

        return view('reservation.index', compact('cart'));
    }

    public function confirm(Request $request)
    {
        // Valider les données de base
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'passenger_first_name.*.*' => 'required|string|max:255',
            'passenger_last_name.*.*' => 'required|string|max:255',
            'terms' => 'required',
        ], [
            'terms.required' => 'Vous devez accepter les conditions générales.',
            'passenger_first_name.*.*.required' => 'Le prénom du passager est requis.',
            'passenger_last_name.*.*.required' => 'Le nom du passager est requis.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Récupérer le panier
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('flights.index')->with('error', 'Votre panier est vide.');
        }

        
        session()->put('passenger_info', [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'passengers' => $request->passenger_first_name,
            'passengers_last_name' => $request->passenger_last_name,
            'terms_accepted' => true
        ]);

        
        return redirect()->route('reservation.payment');
    }

    public function showPayment()
    {
        $cart = session()->get('cart', []);
        $passengerInfo = session()->get('passenger_info', []);
        
        if (empty($cart) || empty($passengerInfo)) {
            return redirect()->route('flights.index')->with('error', 'Informations incomplètes pour la réservation.');
        }

        return view('reservation.payment', compact('cart', 'passengerInfo'));
    }

    public function processPayment(Request $request)
    {
        // Valider les données du paiement
        $validator = Validator::make($request->all(), [
            'payment_method' => 'required|in:card,paypal',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        
        $cart = session()->get('cart', []);
        $passengerInfo = session()->get('passenger_info', []);
        
        if (empty($cart) || empty($passengerInfo)) {
            return redirect()->route('flights.index')->with('error', 'Informations incomplètes pour la réservation.');
        }

        
        DB::beginTransaction();

        try {
            // Créer la réservation principale
            $reservation = new Reservation([
                'user_id' => Auth::check() ? Auth::id() : null,
                'first_name' => $passengerInfo['first_name'],
                'last_name' => $passengerInfo['last_name'],
                'email' => $passengerInfo['email'],
                'phone' => $passengerInfo['phone'] ?? null,
                'reserved_at' => now()
            ]);
            $reservation->save();

            $totalAmount = 0;
            $tickets = [];

            // Pour chaque vol dans le panier
            foreach ($cart as $flightId => $item) {
                $flight = Flight::find($flightId);
                if (!$flight) {
                    DB::rollBack();
                    return redirect()->back()->with('error', 'Un vol sélectionné n\'est plus disponible.');
                }

                //est ce qu'il y a assez de place
                if ($flight->available_seats < $item['quantity']) {
                    DB::rollBack();
                    return redirect()->back()->with('error', 'Il n\'y a pas assez de places disponibles pour le vol ' . $flight->flight_number);
                }

                // Pour chaque passager
                for ($i = 0; $i < $item['quantity']; $i++) {
                    
                    $passengerFirstName = $passengerInfo['passengers'][$flightId][$i] ?? $passengerInfo['first_name'];
                    $passengerLastName = $passengerInfo['passengers_last_name'][$flightId][$i] ?? $passengerInfo['last_name'];

                    
                    $ticket = Ticket::create([
                        'reservation_id' => $reservation->id,
                        'flight_id' => $flightId,
                        'passager_first_name' => $passengerFirstName, // Correction ici
                        'passager_last_name' => $passengerLastName,   // Correction ici
                        'passager_email' => $passengerInfo['email']   // Correction ici
                    ]);
                    
                    $tickets[] = $ticket;
                    $totalAmount += $flight->price;
                }

                
                $flight->available_seats -= $item['quantity'];
                $flight->save();
            }

            
            
            
            DB::commit();
            
            
            session()->put('reservation', $reservation);
            session()->put('tickets', $tickets);
            session()->put('total', $totalAmount);
            
            
            session()->forget(['cart', 'passenger_info']);

            
            return redirect()->route('reservation.confirmation');
        } catch (\Exception $e) {
            
            DB::rollBack();
            return redirect()->back()->with('error', 'Une erreur s\'est produite lors du paiement: ' . $e->getMessage());
        }
    }

    public function showConfirmation()
    {
        if (!session()->has('reservation')) {
            return redirect()->route('flights.index');
        }

        return view('reservation.confirmation');
    }
}
