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
            'passenger_first_name.*' => 'required|string|max:255',
            'passenger_last_name.*' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Récupérer le panier
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('flights.index')->with('error', 'Votre panier est vide.');
        }

        // Commencer une transaction pour s'assurer que toutes les opérations sont effectuées ou aucune
        DB::beginTransaction();

        try {
            // Créer la réservation principale
            $reservation = new Reservation([
                'user_id' => Auth::check() ? Auth::id() : null,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'reserved_at' => now()
            ]);
            $reservation->save();

            // Pour chaque vol dans le panier
            foreach ($cart as $flightId => $item) {
                $flight = Flight::find($flightId);
                if (!$flight) {
                    // Si un vol n'est pas trouvé, annuler toute la transaction
                    DB::rollBack();
                    return redirect()->back()->with('error', 'Un vol sélectionné n\'est plus disponible.');
                }

                // Vérifier s'il y a suffisamment de places disponibles
                if ($flight->available_seats < $item['passengers']) {
                    DB::rollBack();
                    return redirect()->back()->with('error', 'Il n\'y a pas assez de places disponibles pour le vol ' . $flight->id);
                }

                // Pour chaque passager (en utilisant les champs dynamiques)
                for ($i = 0; $i < $item['passengers']; $i++) {
                    // Si des noms de passagers spécifiques ont été fournis, utilisez-les
                    $passengerFirstName = $request->passenger_first_name[$flightId][$i] ?? $request->first_name;
                    $passengerLastName = $request->passenger_last_name[$flightId][$i] ?? $request->last_name;

                    // Créer un ticket pour ce passager
                    Ticket::create([
                        'reservation_id' => $reservation->id,
                        'flight_id' => $flightId,
                        'passenger_first_name' => $passengerFirstName,
                        'passenger_last_name' => $passengerLastName,
                        'email' => $request->email
                    ]);
                }

                // Mettre à jour le nombre de places disponibles
                $flight->available_seats -= $item['passengers'];
                $flight->save();
            }

            // Si tout s'est bien passé, valider la transaction
            DB::commit();
            
            // Vider le panier
            session()->forget('cart');

            // Rediriger vers la page de confirmation avec un message de succès
            return redirect()->route('home')->with('success', 'Réservation confirmée! Un email de confirmation vous a été envoyé.');
        } catch (\Exception $e) {
            // En cas d'erreur, annuler la transaction
            DB::rollBack();
            return redirect()->back()->with('error', 'Une erreur s\'est produite lors de la réservation: ' . $e->getMessage());
        }
    }
}
