<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdministrateurController extends Controller
{
    //Tableau de bord
    public function dashboard()
    {
        //Recuperer les statistiques
        $stats = [
            'patients' => User::where('role','patient')->count(),
            'medecins' => User::where('role','medecin')->count(),
            'secretaires' => User::where('role','secretaire')->count(),
        ];

        //Envoyer les stats a la vue
        return view('administrateur.dashboard', compact('stats'));
    }

    //Liste des utilisateurs
    public function indexUtilisateurs()
    {
        $utilisateurs = User::all();
        return view('administrateur.utilisateurs.index', compact('utilisateurs'));
    }

    //Formulaire de creation
    public function createUtilisateur()
    {
        return view('administrateur.utilisateurs.create');
    }

    //Enregistrement
    public function storeUtilisateur(Request $request)
    {
        // Valider les donnees du formulaire
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'role' => 'required|in:administrateur,medecin,secretaire,patient',
        ]);

        // Creer l'utilisateur
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('password123'), // mot de passe par defaut
            'role' => $request->role,
        ]);
        // Rediriger avec un message de succes
        return redirect()->route('administrateur.utilisateurs')->with('success', 'Compte cree avec succes !');
    }

    //Suppression
    public function destroyUtilisateur($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('administrateur.utilisateurs')->with('success', 'Utilisateur supprime.');
    }
}
