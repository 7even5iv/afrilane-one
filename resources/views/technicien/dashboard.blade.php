<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-xl text-gray-800 leading-tight">
                    <i class="fas fa-briefcase text-blue-900 mr-2"></i> Espace Intervention
                </h2>
                <p class="text-xs text-gray-500 mt-1">Gérez vos missions et rapports techniques.</p>
            </div>
            <!-- Badge Compteur -->
            <div class="bg-blue-900 text-white text-xs font-bold px-4 py-2 rounded shadow-sm">
                {{ $mes_interventions->where('statut', '!=', 'termine')->count() }} Mission(s) Active(s)
            </div>
        </div>
    </x-slot>

    <!-- BANNIÈRE INFO (Optionnel mais pro) -->
    <div class="bg-blue-50 border-l-4 border-blue-900 p-4 mb-6 rounded-r shadow-sm">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-info-circle text-blue-900"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-blue-900">
                    Rappel : N'oubliez pas de faire signer le client sur la tablette avant de clôturer une intervention.
                </p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <!-- En-tête du tableau -->
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
            <h3 class="font-bold text-gray-700 text-sm uppercase tracking-wider">Planning des opérations</h3>
            <div class="flex space-x-2">
                <span class="h-3 w-3 bg-yellow-400 rounded-full"></span> <span class="text-xs text-gray-500 mr-2">En cours</span>
                <span class="h-3 w-3 bg-green-500 rounded-full"></span> <span class="text-xs text-gray-500">Terminé</span>
            </div>
        </div>

        <div class="divide-y divide-gray-100">
            @forelse($mes_interventions as $intervention)
                <div class="p-6 hover:bg-gray-50 transition duration-150 ease-in-out group">
                    <div class="flex flex-col md:flex-row md:items-center justify-between">
                        
                        <!-- 1. DATE & INFO CLIENT -->
                        <div class="flex items-start space-x-4 md:w-1/2">
                            <!-- Date Box -->
                            <div class="flex-shrink-0 flex flex-col items-center justify-center w-14 h-14 bg-white border border-gray-200 rounded text-gray-600 shadow-sm">
                                <span class="text-lg font-bold leading-none">{{ \Carbon\Carbon::parse($intervention->date_debut)->format('d') }}</span>
                                <span class="text-[10px] uppercase font-bold text-blue-900">{{ \Carbon\Carbon::parse($intervention->date_debut)->translatedFormat('M') }}</span>
                            </div>
                            
                            <div>
                                <h4 class="text-lg font-bold text-gray-800 group-hover:text-blue-900 transition">
                                    {{ $intervention->client->nom_entreprise }}
                                </h4>
                                <div class="flex items-center text-sm text-gray-500 mt-1">
                                    <i class="fas fa-map-marker-alt text-gray-400 mr-2 w-4 text-center"></i>
                                    {{ $intervention->client->adresse }}
                                </div>
                                <div class="flex items-center text-sm text-gray-500 mt-1">
                                    <i class="fas fa-server text-gray-400 mr-2 w-4 text-center"></i>
                                    {{ $intervention->titre }}
                                </div>
                            </div>
                        </div>

                        <!-- 2. STATUT & ACTIONS -->
                        <div class="mt-4 md:mt-0 flex items-center justify-between md:justify-end md:space-x-6 md:w-1/2">
                            
                            <!-- Statut -->
                            <div class="text-right">
                                @if($intervention->statut == 'termine')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-50 text-green-700 border border-green-100">
                                        <i class="fas fa-check mr-2"></i> CLÔTURÉ
                                    </span>
                                    <p class="text-[10px] text-gray-400 mt-1">Le {{ \Carbon\Carbon::parse($intervention->date_fin)->format('d/m/Y') }}</p>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-yellow-50 text-yellow-700 border border-yellow-100">
                                        <i class="fas fa-sync-alt fa-spin mr-2"></i> EN COURS
                                    </span>
                                    <p class="text-[10px] text-gray-400 mt-1">À traiter</p>
                                @endif
                            </div>

                            <!-- Boutons d'action -->
                            <div>
                                @if($intervention->statut != 'termine')
                                    <a href="{{ route('rapport.create', $intervention->id) }}" 
                                       class="inline-flex items-center justify-center px-5 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-900 hover:bg-blue-800 shadow-sm transition transform hover:-translate-y-0.5">
                                        <i class="fas fa-pen-nib mr-2"></i> Remplir Rapport
                                    </a>
                                @else
                                    <a href="{{ route('rapport.pdf', $intervention->id) }}" 
                                       class="inline-flex items-center justify-center px-5 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 shadow-sm transition">
                                        <i class="fas fa-file-pdf text-red-600 mr-2"></i> Voir PDF
                                    </a>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            @empty
                <!-- État vide -->
                <div class="text-center py-16">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4">
                        <i class="fas fa-tasks text-gray-400 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">Aucune mission</h3>
                    <p class="mt-1 text-gray-500">Vous n'avez aucune intervention planifiée pour le moment.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>