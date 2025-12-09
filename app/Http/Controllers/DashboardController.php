<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;
use App\Models\Intervention;
use App\Models\Paiement;
use App\Models\EtudiantInfo;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. Logique pour l'ADMIN
        if ($user->role === 'admin') {
            // On calcule le vrai argent total encaissé
            $total_recettes = Paiement::sum('montant');
            
            // On compte le nombre d'étudiants
            $total_etudiants = User::where('role', 'etudiant')->count();
            
            // On compte les interventions terminées
            $interventions_terminees = Intervention::where('statut', 'termine')->count();

            return view('admin.dashboard', compact('total_recettes', 'total_etudiants', 'interventions_terminees'));
        }

        // 2. Logique pour le TECHNICIEN
        elseif ($user->role === 'technicien') {
            // On récupère uniquement LES interventions de CE technicien
            $mes_interventions = Intervention::where('technicien_id', $user->id)
                                             ->with('client') // On charge les infos du client en même temps
                                             ->orderBy('date_debut', 'desc')
                                             ->get();

            return view('technicien.dashboard', compact('mes_interventions'));
        }

        // 3. Logique pour l'ÉTUDIANT
        elseif ($user->role === 'etudiant') {
            // On récupère ses infos scolaires
            $infos = EtudiantInfo::where('user_id', $user->id)->with('filiere')->first();
            
            // Combien il a déjà payé ?
            $deja_paye = Paiement::where('etudiant_info_id', $infos->id ?? 0)->sum('montant');
            
            // Combien coûte sa formation ?
            $cout_total = $infos->filiere->prix_total ?? 0;
            
            // Le reste à payer
            $reste = $cout_total - $deja_paye;

            return view('etudiant.dashboard', compact('infos', 'deja_paye', 'reste'));
        }

        // Par défaut
        return view('dashboard');
    }

    // Afficher le formulaire
    public function createRapport($id)
    {
        $intervention = Intervention::findOrFail($id);
        
        // Sécurité : Vérifier que c'est bien le technicien concerné
        if(Auth::id() !== $intervention->technicien_id) {
            abort(403, "Ce n'est pas votre intervention !");
        }

        return view('technicien.rapport', compact('intervention'));
    }

    // Sauvegarder le rapport + Signature
    public function storeRapport(Request $request, $id)
    {
        $intervention = Intervention::findOrFail($id);

        // 1. Validation
        $request->validate([
            'description' => 'required',
            'signature' => 'required', // C'est la chaîne Base64 de l'image
        ]);

        // 2. Traitement de l'image (Signature)
        // La signature arrive sous forme "data:image/png;base64,....."
        $image_parts = explode(";base64,", $request->signature);
        $image_base64 = base64_decode($image_parts[1]);
        
        // On crée un nom de fichier unique
        $fileName = 'signatures/intervention_' . $id . '_' . time() . '.png';
        
        // On sauvegarde dans le dossier 'storage/app/public/signatures'
        \Storage::disk('public')->put($fileName, $image_base64);

        // 3. Mise à jour de l'intervention
        $intervention->update([
            'description' => $request->description,
            'statut' => 'termine',
            'date_fin' => now(),
            'signature_client_path' => $fileName
        ]);

        return redirect()->route('dashboard')->with('success', 'Rapport envoyé avec succès !');
    }

    public function downloadPdf($id)
    {
        $intervention = Intervention::findOrFail($id);

        // On charge la vue qu'on vient de créer
        $pdf = Pdf::loadView('pdf.rapport', compact('intervention'));

        // On lance le téléchargement
        return $pdf->download('Rapport_Intervention_'.$id.'.pdf');
    }

    // SIMULATION DU PAIEMENT MOBILE
    public function payerScolarite(Request $request)
    {
        $user = Auth::user();
        
        // On récupère les infos de l'étudiant
        $infos = EtudiantInfo::where('user_id', $user->id)->first();

        // Validation
        $request->validate([
            'montant' => 'required|numeric|min:1000',
            'telephone' => 'required|numeric', // Le numéro OM/MOMO
            'type' => 'required' // OM ou MOMO
        ]);

        // --- ICI, C'EST LA SIMULATION ---
        // Dans la vraie vie, on appellerait l'API CinetPay ou Campay ici.
        // Pour la démo, on considère que le paiement passe toujours.
        
        // Enregistrement du paiement
        Paiement::create([
            'etudiant_info_id' => $infos->id,
            'montant' => $request->montant,
            'type_paiement' => $request->type, // 'OM' ou 'MOMO'
            'date_paiement' => now(),
            'reference_transaction' => strtoupper($request->type) . '-' . time() . rand(100,999)
        ]);

        return redirect()->back()->with('success', 'Paiement effectué avec succès ! Votre accès est mis à jour.');
    }

    // --- PARTIE ADMIN : CRÉATION ---

    public function createIntervention()
    {
        // On a besoin de la liste des techniciens et des clients pour le menu déroulant
        $techniciens = User::where('role', 'technicien')->get();
        $clients = \App\Models\Client::all();
        
        return view('admin.create_intervention', compact('techniciens', 'clients'));
    }

    public function storeIntervention(Request $request)
    {
        $request->validate([
            'titre' => 'required',
            'client_id' => 'required',
            'technicien_id' => 'required',
            'description' => 'required',
            'date_debut' => 'required|date'
        ]);

        Intervention::create([
            'titre' => $request->titre,
            'client_id' => $request->client_id,
            'technicien_id' => $request->technicien_id,
            'description' => $request->description,
            'date_debut' => $request->date_debut,
            'statut' => 'planifie'
        ]);

        return redirect()->route('dashboard')->with('success', 'Nouvelle intervention planifiée avec succès !');
    }
}