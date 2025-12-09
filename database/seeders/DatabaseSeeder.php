<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Filiere;
use App\Models\EtudiantInfo;
use App\Models\Client;
use App\Models\Intervention;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Création des Filières
        $dev = Filiere::create([
            'nom' => 'Génie Logiciel & Web',
            'prix_total' => 350000,
            'description' => 'Formation complète Fullstack Laravel/React'
        ]);

        $reseau = Filiere::create([
            'nom' => 'Administration Réseaux Cisco',
            'prix_total' => 400000,
            'description' => 'Préparation à la certification CCNA'
        ]);

        // 2. Création des Utilisateurs Clés (Login / Mot de passe)

        // LE SUPER ADMIN (C'est TOI pour la démo)
        User::create([
            'name' => 'Major Promo',
            'email' => 'admin@afrilane.com',
            'password' => Hash::make('password'), // Mot de passe : password
            'role' => 'admin',
            'phone' => '699000000'
        ]);

        // UN TECHNICIEN
        $tech = User::create([
            'name' => 'Jean Technicien',
            'email' => 'jean@afrilane.com',
            'password' => Hash::make('password'),
            'role' => 'technicien',
            'phone' => '677112233'
        ]);

        // UNE SECRÉTAIRE
        User::create([
            'name' => 'Sarah Accueil',
            'email' => 'sarah@afrilane.com',
            'password' => Hash::make('password'),
            'role' => 'secretaire',
            'phone' => '655443322'
        ]);

        // 3. Création d'un Étudiant (Lié à la filière Dév)
        $etudiant = User::create([
            'name' => 'Junior Etudiant',
            'email' => 'junior@student.com',
            'password' => Hash::make('password'),
            'role' => 'etudiant',
            'phone' => '690909090'
        ]);

        // On lie l'étudiant à sa filière
        EtudiantInfo::create([
            'user_id' => $etudiant->id,
            'filiere_id' => $dev->id,
            'matricule' => 'AFRI-2025-001',
            'qr_code_path' => 'qrcode_dummy.png'
        ]);

        // 4. Création de Clients Entreprises
        $client1 = Client::create([
            'nom_entreprise' => 'Hôtel Sawa',
            'contact_personne' => 'M. le Directeur',
            'telephone' => '233445566',
            'adresse' => 'Bonanjo, Douala'
        ]);

        Client::create([
            'nom_entreprise' => 'Camtel Direction',
            'contact_personne' => 'Mme RH',
            'telephone' => '222222222',
            'adresse' => 'Boulevard du 20 mai, Yaoundé'
        ]);

        // 5. Création d'une Intervention (Pour le technicien)
        Intervention::create([
            'client_id' => $client1->id,
            'technicien_id' => $tech->id,
            'titre' => 'Réparation Wi-Fi Hall',
            'description' => 'Le signal est faible dans le hall principal.',
            'statut' => 'en_cours', // planifie, en_cours, termine
            'date_debut' => now(),
        ]);
    }
}