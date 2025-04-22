<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\PanierController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use App\Http\Controllers\Gestion\DashboardController;
use App\Http\Controllers\Gestion\FlightController as GestionFlightController;
use App\Http\Controllers\Gestion\ReservationController as GestionReservationController;
use App\Http\Controllers\Gestion\UserController;
use App\Http\Middleware\GestionnaireMiddleware;
use Illuminate\Support\Facades\Route;

// Routes publiques
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/flights', [FlightController::class, 'index'])->name('flights.index');

// Routes pour le panier et la réservation
Route::post('/panier/add', [PanierController::class, 'add'])->name('panier.add');
Route::get('/panier', [PanierController::class, 'view'])->name('panier.view');
Route::delete('/panier/{flightId}', [PanierController::class, 'remove'])->name('panier.remove');
Route::put('/panier/{flightId}', [PanierController::class, 'update'])->name('panier.update');

// Routes pour la réservation
Route::get('/reservation', [ReservationController::class, 'index'])->name('reservation.index');
Route::post('/reservation/confirm', [ReservationController::class, 'confirm'])->name('reservation.confirm');
Route::get('/reservation/payment', [ReservationController::class, 'showPayment'])->name('reservation.payment');
Route::post('/reservation/process-payment', [ReservationController::class, 'processPayment'])->name('reservation.process-payment');
Route::get('/reservation/confirmation', [ReservationController::class, 'showConfirmation'])->name('reservation.confirmation');

// Routes authentifiées
Route::middleware('auth')->group(function () {
    // Dashboard client
    Route::get('/dashboard', [ClientDashboardController::class, 'index'])->middleware('verified')->name('dashboard');
    Route::get('/dashboard/reservations', [ClientDashboardController::class, 'reservations'])->name('client.reservations');
    Route::get('/dashboard/reservations/{id}', [ClientDashboardController::class, 'showReservation'])->name('client.reservations.show');
    
    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Routes de gestion (administration) protégées par le middleware gestionnaire
    Route::middleware(GestionnaireMiddleware::class)->prefix('gestion')->name('gestion.')->group(function () {
        // Tableau de bord de gestion
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        
        // Gestion des vols
        Route::resource('flights', GestionFlightController::class);
        
        // Gestion des réservations
        Route::resource('reservations', GestionReservationController::class);
        
        // Gestion des utilisateurs
        Route::resource('users', UserController::class);
    });
});

require __DIR__.'/auth.php';
