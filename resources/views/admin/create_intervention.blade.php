<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <i class="fas fa-plus-circle text-blue-800 mr-2"></i>
            <span class="font-semibold text-xl text-gray-800">Nouvelle Intervention</span>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto py-12">
        <div class="bg-white shadow-sm sm:rounded-lg p-6 border border-gray-200">
            
            <form action="{{ route('admin.intervention.store') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Titre -->
                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-1">Titre de la mission</label>
                        <input type="text" name="titre" class="w-full rounded border-gray-300" placeholder="Ex: Maintenance Fibre" required>
                    </div>
                    
                    <!-- Date -->
                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-1">Date prévue</label>
                        <input type="datetime-local" name="date_debut" class="w-full rounded border-gray-300" required>
                    </div>

                    <!-- Client -->
                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-1">Client</label>
                        <select name="client_id" class="w-full rounded border-gray-300">
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->nom_entreprise }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Technicien -->
                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-1">Affecter au Technicien</label>
                        <select name="technicien_id" class="w-full rounded border-gray-300">
                            @foreach($techniciens as $tech)
                                <option value="{{ $tech->id }}">{{ $tech->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <label class="block font-medium text-sm text-gray-700 mb-1">Description détaillée</label>
                    <textarea name="description" rows="4" class="w-full rounded border-gray-300" placeholder="Instructions pour le technicien..."></textarea>
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('dashboard') }}" class="text-gray-600 underline mr-4 mt-2">Annuler</a>
                    <button type="submit" class="bg-blue-900 text-white px-6 py-2 rounded font-bold hover:bg-blue-800 transition">
                        Planifier la mission
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>