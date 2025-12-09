<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Afficher le formulaire
    Route::get('/intervention/{id}/rapport', [DashboardController::class, 'createRapport'])
        ->name('rapport.create');
        
    // Sauvegarder le rapport (POST)
    Route::post('/intervention/{id}/rapport', [DashboardController::class, 'storeRapport'])
        ->name('rapport.store');

        // Route de paiement
    Route::post('/paiement/scolarite', [DashboardController::class, 'payerScolarite'])
        ->name('paiement.process');

        // Route pour afficher le formulaire de création
    Route::get('/admin/intervention/create', [App\Http\Controllers\DashboardController::class, 'createIntervention'])->name('admin.intervention.create');
    
    // Route pour enregistrer
    Route::post('/admin/intervention/store', [App\Http\Controllers\DashboardController::class, 'storeIntervention'])->name('admin.intervention.store');

    
    // Route Page d'accueil dynamique
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // Route pour envoyer un message
    Route::post('/contact', [HomeController::class, 'sendMessage'])->name('contact.send');

        // GESTION COMPLÈTE (CRUD)
    Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
        // Routes pour les Utilisateurs (Techniciens, Étudiants...)
        Route::resource('users', App\Http\Controllers\Admin\UserController::class);
        
        // Routes pour les Clients (Entreprises)
        Route::resource('clients', App\Http\Controllers\Admin\ClientController::class);
    });
});

Route::get('/intervention/{id}/pdf', [DashboardController::class, 'downloadPdf'])
    ->name('rapport.pdf');

require __DIR__.'/auth.php';
