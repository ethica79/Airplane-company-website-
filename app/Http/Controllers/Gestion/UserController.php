<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Affiche la liste des utilisateurs
     */
    public function index()
    {
        $users = User::all();
        return view('gestion.users.index', compact('users'));
    }

    /**
     * Affiche le formulaire de création d'un utilisateur
     */
    public function create()
    {
        return view('gestion.users.create');
    }

    /**
     * Enregistre un nouvel utilisateur dans la base de données
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:client,gestionnaire',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('gestion.users.index')->with('success', 'Utilisateur créé avec succès');
    }

    /**
     * Affiche le formulaire d'édition d'un utilisateur
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('gestion.users.edit', compact('user'));
    }

    /**
     * Met à jour un utilisateur dans la base de données
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:client,gestionnaire',
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'required|string|min:8|confirmed';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        
        $user->save();

        return redirect()->route('gestion.users.index')->with('success', 'Utilisateur mis à jour avec succès');
    }

    /**
     * Supprime un utilisateur de la base de données
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Empêcher la suppression du propre compte de l'utilisateur connecté
        if ($user->id === auth()->id()) {
            return redirect()->route('gestion.users.index')->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }
        
        // Vérifier si l'utilisateur a des réservations
        if ($user->reservations()->count() > 0) {
            return redirect()->route('gestion.users.index')->with('error', 'Cet utilisateur ne peut pas être supprimé car il a des réservations associées.');
        }
        
        $user->delete();

        return redirect()->route('gestion.users.index')->with('success', 'Utilisateur supprimé avec succès');
    }
}