<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ isset($client) ? 'Modifier Client' : 'Nouveau Client' }}
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto py-6">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <form action="{{ isset($client) ? route('admin.clients.update', $client->id) : route('admin.clients.store') }}" method="POST">
                @csrf
                @if(isset($client)) @method('PUT') @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nom Entreprise</label>
                        <input type="text" name="nom_entreprise" value="{{ $client->nom_entreprise ?? '' }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Personne de contact</label>
                        <input type="text" name="contact_personne" value="{{ $client->contact_personne ?? '' }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Téléphone</label>
                        <input type="text" name="telephone" value="{{ $client->telephone ?? '' }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Adresse / Ville</label>
                        <input type="text" name="adresse" value="{{ $client->adresse ?? '' }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <a href="{{ route('admin.clients.index') }}" class="text-gray-500 mr-4 mt-2">Annuler</a>
                    <button type="submit" class="bg-blue-800 text-white px-6 py-2 rounded shadow hover:bg-blue-900 transition">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>