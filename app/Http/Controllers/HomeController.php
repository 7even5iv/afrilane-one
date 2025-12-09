<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Client;
use App\Models\Message;

class HomeController extends Controller
{
    // 1. AFFICHER LA PAGE D'ACCUEIL AVEC DES VRAIS CHIFFRES
    public function index()
    {
        // On compte les vrais étudiants dans la base
        $count_etudiants = User::where('role', 'etudiant')->count();
        
        // On compte les entreprises clientes
        $count_clients = Client::count();

        // On peut tricher un peu pour le marketing (ex: ajouter une base fixe)
        // Mais pour le Major, on montre les vrais chiffres dynamiques
        
        return view('welcome', compact('count_etudiants', 'count_clients'));
    }

    // 2. GÉRER LE FORMULAIRE DE CONTACT
    public function sendMessage(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email',
            'contenu' => 'required|string'
        ]);

        Message::create([
            'nom' => $request->nom,
            'email' => $request->email,
            'contenu' => $request->contenu
        ]);

        // On revient sur la page avec un message de succès (Ancre #contact)
        return redirect()->to('/#contact')->with('success', 'Votre message a bien été envoyé à notre équipe !');
    }
}