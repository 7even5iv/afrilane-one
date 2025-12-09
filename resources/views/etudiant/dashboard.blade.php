<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-gray-800 leading-tight">
                <i class="fas fa-graduation-cap text-blue-900 mr-2"></i> Espace Académique
            </h2>
            <div class="text-xs text-gray-500">
                Matricule: <span class="font-mono font-bold text-gray-800">{{ $infos->matricule ?? 'N/A' }}</span>
            </div>
        </div>
    </x-slot>

    <!-- Feedback Message -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-600 p-4 shadow-sm rounded-r flex items-center justify-between">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-600 mr-3 text-xl"></i>
                <div>
                    <p class="text-sm text-green-800 font-bold">Succès</p>
                    <p class="text-xs text-green-700">{{ session('success') }}</p>
                </div>
            </div>
            <button onclick="this.parentElement.style.display='none'" class="text-green-600 hover:text-green-800"><i class="fas fa-times"></i></button>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- COLONNE GAUCHE : CARTE D'ACCÈS NUMÉRIQUE -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden relative">
                <!-- Bandeau Supérieur -->
                <div class="h-24 bg-blue-900 relative">
                    <div class="absolute inset-0 opacity-20">
                        <i class="fas fa-network-wired text-white text-6xl absolute -bottom-4 -right-4"></i>
                    </div>
                    <div class="absolute top-4 left-4 flex items-center space-x-2">
                         <img src="{{ asset('logo.png') }}" alt="Logo" class="h-8 bg-white rounded p-0.5">
                         <span class="text-white font-bold text-xs tracking-widest">AFRILANE PASS</span>
                    </div>
                </div>

                <!-- Contenu Carte -->
                <div class="px-6 pb-6 text-center relative -mt-12">
                    <!-- Photo (Initiale) -->
                    <div class="w-24 h-24 mx-auto bg-white rounded-full p-1 shadow-md">
                        <div class="w-full h-full bg-gray-100 rounded-full flex items-center justify-center text-blue-900 text-3xl font-bold border border-gray-200">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>

                    <h3 class="mt-4 text-lg font-bold text-gray-800">{{ Auth::user()->name }}</h3>
                    <p class="text-xs text-blue-600 font-bold uppercase mb-4">{{ $infos->filiere->nom ?? 'Étudiant' }}</p>

                    <div class="border-t border-gray-100 pt-6">
                        @if($reste <= 0)
                            <div class="p-2 bg-white inline-block rounded-lg border-2 border-blue-900 shadow-sm">
                                {!! QrCode::size(140)->color(30, 58, 138)->generate($infos->matricule . ' - ACCES AUTORISE') !!}
                            </div>
                            <div class="mt-4 flex justify-center">
                                <span class="bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full font-bold border border-green-200 flex items-center">
                                    <i class="fas fa-check-circle mr-1"></i> ACCÈS VALIDE
                                </span>
                            </div>
                        @else
                            <div class="h-40 w-40 mx-auto bg-gray-50 rounded-lg flex flex-col items-center justify-center border-2 border-dashed border-gray-300">
                                <i class="fas fa-lock text-4xl text-gray-300 mb-2"></i>
                                <span class="text-xs text-gray-400 font-medium">QR Code Masqué</span>
                            </div>
                            <div class="mt-4 flex justify-center">
                                <span class="bg-red-100 text-red-800 text-xs px-3 py-1 rounded-full font-bold border border-red-200 flex items-center">
                                    <i class="fas fa-ban mr-1"></i> ACCÈS RESTREINT
                                </span>
                            </div>
                        @endif
                    </div>
                    
                    <p class="text-[10px] text-gray-400 mt-6 uppercase">Carte strictement personnelle</p>
                </div>
            </div>
        </div>

        <!-- COLONNE DROITE : FINANCES & INFOS -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Carte Financière -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                    <h3 class="font-bold text-gray-700 text-sm uppercase">Situation Financière</h3>
                    <i class="fas fa-wallet text-gray-400"></i>
                </div>
                
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center mb-8">
                        <div class="p-4 rounded border border-gray-100 bg-gray-50">
                            <p class="text-xs text-gray-500 uppercase">Coût Total</p>
                            <p class="text-lg font-bold text-gray-800">{{ number_format($infos->filiere->prix_total, 0, ',', ' ') }} <span class="text-xs">FCFA</span></p>
                        </div>
                        <div class="p-4 rounded border border-gray-100 bg-gray-50">
                            <p class="text-xs text-gray-500 uppercase">Déjà Payé</p>
                            <p class="text-lg font-bold text-blue-700">{{ number_format($deja_paye, 0, ',', ' ') }} <span class="text-xs">FCFA</span></p>
                        </div>
                        <div class="p-4 rounded border {{ $reste > 0 ? 'border-red-100 bg-red-50' : 'border-green-100 bg-green-50' }}">
                            <p class="text-xs {{ $reste > 0 ? 'text-red-500' : 'text-green-500' }} uppercase">Reste à payer</p>
                            <p class="text-lg font-bold {{ $reste > 0 ? 'text-red-700' : 'text-green-700' }}">{{ number_format($reste, 0, ',', ' ') }} <span class="text-xs">FCFA</span></p>
                        </div>
                    </div>

                    @if($reste > 0)
                        <div class="bg-blue-50 border border-blue-100 rounded-lg p-6">
                            <h4 class="font-bold text-blue-900 mb-2 flex items-center">
                                <i class="fas fa-credit-card mr-2"></i> Régulariser ma situation
                            </h4>
                            <p class="text-sm text-blue-700 mb-4">Utilisez le formulaire sécurisé ci-dessous pour débloquer votre accès.</p>

                            <form action="{{ route('paiement.process') }}" method="POST" class="flex flex-col md:flex-row gap-4">
                                @csrf
                                <div class="flex-1">
                                    <label class="block text-xs font-bold text-blue-800 mb-1">N° Mobile (OM/MOMO)</label>
                                    <input type="text" name="telephone" placeholder="699..." class="w-full rounded border-blue-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm" required>
                                </div>
                                <div class="flex-1">
                                    <label class="block text-xs font-bold text-blue-800 mb-1">Montant</label>
                                    <input type="number" name="montant" value="{{ $reste }}" max="{{ $reste }}" class="w-full rounded border-blue-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm" required>
                                </div>
                                <div class="flex-1">
                                    <label class="block text-xs font-bold text-blue-800 mb-1">Opérateur</label>
                                    <select name="type" class="w-full rounded border-blue-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm bg-white">
                                        <option value="OM">Orange Money</option>
                                        <option value="MOMO">MTN Mobile Money</option>
                                    </select>
                                </div>
                                <div class="flex items-end">
                                    <button type="submit" class="w-full md:w-auto bg-blue-900 text-white font-bold py-2 px-6 rounded shadow hover:bg-blue-800 transition transform hover:-translate-y-0.5">
                                        Payer
                                    </button>
                                </div>
                            </form>
                            <div class="mt-3 flex items-center justify-end space-x-2 opacity-60">
                                <i class="fab fa-cc-visa text-2xl text-blue-900"></i>
                                <i class="fab fa-cc-mastercard text-2xl text-blue-900"></i>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-6 bg-green-50 rounded border border-green-100">
                            <i class="fas fa-check-circle text-4xl text-green-500 mb-2"></i>
                            <h4 class="font-bold text-green-800">Compte à jour</h4>
                            <p class="text-sm text-green-600">Merci de votre confiance.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Infos Complémentaires -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="font-bold text-gray-700 text-sm uppercase mb-4">Informations Formation</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex justify-between border-b border-gray-50 pb-2">
                        <span class="text-gray-500">Filière</span>
                        <span class="font-bold text-gray-800">{{ $infos->filiere->nom ?? 'Standard' }}</span>
                    </li>
                    <li class="flex justify-between border-b border-gray-50 pb-2">
                        <span class="text-gray-500">Session</span>
                        <span class="font-bold text-gray-800">2025 - 1</span>
                    </li>
                    <li class="flex justify-between pb-2">
                        <span class="text-gray-500">Email Contact</span>
                        <span class="font-bold text-blue-600">scolarite@afrilane.com</span>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</x-app-layout>