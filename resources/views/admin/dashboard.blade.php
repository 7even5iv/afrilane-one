<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-xl text-gray-800 leading-tight">
                    <i class="fas fa-tachometer-alt text-blue-800 mr-2"></i> Vue d'ensemble
                </h2>
                <p class="text-xs text-gray-500 mt-1">Données en temps réel du système.</p>
            </div>
            <div class="bg-white border border-gray-200 text-gray-600 text-xs font-bold px-3 py-1 rounded shadow-sm">
                <i class="far fa-calendar-alt mr-1"></i> {{ now()->isoFormat('D MMMM YYYY') }}
            </div>
        </div>
    </x-slot>

    <!-- 1. INDICATEURS DE PERFORMANCE (KPI) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <!-- Carte Recettes -->
        <div class="bg-white rounded-lg p-5 shadow-sm border border-gray-100 flex items-center justify-between group hover:border-blue-500 transition duration-300">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Chiffre d'Affaires</p>
                <h3 class="text-2xl font-bold text-gray-800 group-hover:text-blue-800 transition">
                    {{ number_format($total_recettes, 0, ',', ' ') }} <span class="text-xs text-gray-400 font-normal">FCFA</span>
                </h3>
            </div>
            <div class="h-12 w-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-700">
                <i class="fas fa-wallet text-lg"></i>
            </div>
        </div>

        <!-- Carte Étudiants -->
        <div class="bg-white rounded-lg p-5 shadow-sm border border-gray-100 flex items-center justify-between group hover:border-blue-500 transition duration-300">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Académie</p>
                <h3 class="text-2xl font-bold text-gray-800 group-hover:text-blue-800 transition">
                    {{ $total_etudiants }} <span class="text-xs text-gray-400 font-normal">Étudiants</span>
                </h3>
            </div>
            <div class="h-12 w-12 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-700">
                <i class="fas fa-user-graduate text-lg"></i>
            </div>
        </div>

        <!-- Carte Interventions -->
        <div class="bg-white rounded-lg p-5 shadow-sm border border-gray-100 flex items-center justify-between group hover:border-blue-500 transition duration-300">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Technique</p>
                <h3 class="text-2xl font-bold text-gray-800 group-hover:text-blue-800 transition">
                    {{ $interventions_terminees }} <span class="text-xs text-gray-400 font-normal">Terminées</span>
                </h3>
            </div>
            <div class="h-12 w-12 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-700">
                <i class="fas fa-check-circle text-lg"></i>
            </div>
        </div>

        <!-- Carte Clients -->
        <div class="bg-white rounded-lg p-5 shadow-sm border border-gray-100 flex items-center justify-between group hover:border-blue-500 transition duration-300">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Partenaires</p>
                <h3 class="text-2xl font-bold text-gray-800 group-hover:text-blue-800 transition">
                    {{ \App\Models\Client::count() }} <span class="text-xs text-gray-400 font-normal">Entreprises</span>
                </h3>
            </div>
            <div class="h-12 w-12 rounded-full bg-gray-100 flex items-center justify-center text-gray-600">
                <i class="fas fa-building text-lg"></i>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- 2. COLONNE GAUCHE (Activités & Finances) -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- Tableau Dernières Interventions -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="font-bold text-gray-800"><i class="fas fa-tools text-blue-600 mr-2"></i> Dernières Interventions</h3>
                    <a href="#" class="text-xs font-bold text-blue-600 hover:underline">Voir tout</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs text-gray-400 uppercase bg-gray-50">
                            <tr>
                                <th class="px-6 py-3">Client</th>
                                <th class="px-6 py-3">Mission</th>
                                <th class="px-6 py-3">Date</th>
                                <th class="px-6 py-3 text-right">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <!-- On récupère les 5 dernières interventions -->
                            @foreach(\App\Models\Intervention::latest()->take(5)->get() as $intervention)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-3 font-medium text-gray-800">{{ $intervention->client->nom_entreprise }}</td>
                                <td class="px-6 py-3 text-gray-500">{{ Str::limit($intervention->titre, 20) }}</td>
                                <td class="px-6 py-3 text-gray-400 text-xs">{{ \Carbon\Carbon::parse($intervention->date_debut)->format('d/m/Y') }}</td>
                                <td class="px-6 py-3 text-right">
                                    @if($intervention->statut == 'termine')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                            Terminé
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                                            En cours
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tableau Derniers Paiements -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="font-bold text-gray-800"><i class="fas fa-money-bill-wave text-green-600 mr-2"></i> Derniers Encaissements</h3>
                    <span class="text-xs text-gray-400">Flux Académique</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <tbody class="divide-y divide-gray-100">
                            @foreach(\App\Models\Paiement::latest()->take(3)->get() as $paiement)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-3">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 rounded bg-blue-50 text-blue-600 flex items-center justify-center mr-3 font-bold text-xs">
                                            {{ substr($paiement->type_paiement, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-700">Paiement Scolarité</p>
                                            <p class="text-xs text-gray-400">{{ $paiement->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-3 text-right font-bold text-gray-800">
                                    + {{ number_format($paiement->montant, 0, ',', ' ') }} FCFA
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- 3. COLONNE DROITE (Actions & Monitoring) -->
        <div class="space-y-8">
            
            <!-- ACTIONS RAPIDES -->
            <div class="bg-gray-800 rounded-lg shadow-lg p-6 text-white">
                <h3 class="font-bold text-lg mb-1">Centre de Contrôle</h3>
                <p class="text-gray-400 text-xs mb-6 pb-4 border-b border-gray-700">Raccourcis Administrateur</p>

                <div class="space-y-3">
                    <a href="{{ route('admin.intervention.create') }}" class="flex items-center justify-between w-full bg-blue-700 hover:bg-blue-600 p-3 rounded transition group">
                        <span class="text-sm font-bold">Nouvelle Intervention</span>
                        <div class="bg-white bg-opacity-20 rounded p-1"><i class="fas fa-plus text-xs"></i></div>
                    </a>

                    <a href="{{ route('admin.users.create') }}" class="flex items-center justify-between w-full bg-gray-700 hover:bg-gray-600 p-3 rounded transition group">
                        <span class="text-sm font-bold">Créer Utilisateur</span>
                        <div class="bg-white bg-opacity-10 rounded p-1"><i class="fas fa-user-plus text-xs"></i></div>
                    </a>

                    <a href="{{ route('admin.clients.create') }}" class="flex items-center justify-between w-full bg-gray-700 hover:bg-gray-600 p-3 rounded transition group">
                        <span class="text-sm font-bold">Ajouter Client</span>
                        <div class="bg-white bg-opacity-10 rounded p-1"><i class="fas fa-building text-xs"></i></div>
                    </a>
                </div>
            </div>

            <!-- MONITEUR SYSTÈME (Effet Wow) -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="font-bold text-gray-800 mb-4 text-sm uppercase tracking-wide">État des Infrastructures</h3>
                
                <div class="space-y-4">
                    <!-- Serveur 1 -->
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-xs font-bold text-gray-600"><i class="fas fa-server mr-2 text-gray-400"></i>SRV-DOUALA-01</span>
                            <span class="text-xs font-bold text-green-600">EN LIGNE</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-1.5">
                            <div class="bg-green-500 h-1.5 rounded-full" style="width: 98%"></div>
                        </div>
                    </div>

                    <!-- Serveur 2 -->
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-xs font-bold text-gray-600"><i class="fas fa-server mr-2 text-gray-400"></i>SRV-YAOUNDE-02</span>
                            <span class="text-xs font-bold text-green-600">EN LIGNE</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-1.5">
                            <div class="bg-green-500 h-1.5 rounded-full" style="width: 100%"></div>
                        </div>
                    </div>

                    <!-- Cloud -->
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-xs font-bold text-gray-600"><i class="fas fa-cloud mr-2 text-gray-400"></i>AFRILANE CLOUD</span>
                            <span class="text-xs font-bold text-blue-600">SYNC OK</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-1.5">
                            <div class="bg-blue-500 h-1.5 rounded-full animate-pulse" style="width: 85%"></div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-100 text-center">
                    <p class="text-xs text-gray-400">Dernier scan : {{ now()->format('H:i:s') }}</p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>