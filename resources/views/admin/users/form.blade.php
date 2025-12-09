<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ isset($user) ? 'Modifier Utilisateur' : 'Nouvel Utilisateur' }}
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto py-6">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <form action="{{ isset($user) ? route('admin.users.update', $user->id) : route('admin.users.store') }}" method="POST">
                @csrf
                @if(isset($user)) @method('PUT') @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nom Complet</label>
                        <input type="text" name="name" value="{{ $user->name ?? old('name') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" value="{{ $user->email ?? old('email') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Téléphone</label>
                        <input type="text" name="phone" value="{{ $user->phone ?? old('phone') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Rôle</label>
                        <select name="role" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="etudiant" {{ (isset($user) && $user->role == 'etudiant') ? 'selected' : '' }}>Étudiant</option>
                            <option value="technicien" {{ (isset($user) && $user->role == 'technicien') ? 'selected' : '' }}>Technicien</option>
                            <option value="secretaire" {{ (isset($user) && $user->role == 'secretaire') ? 'selected' : '' }}>Secrétaire</option>
                            <option value="admin" {{ (isset($user) && $user->role == 'admin') ? 'selected' : '' }}>Administrateur</option>
                        </select>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700">
                            Mot de passe {{ isset($user) ? '(Laisser vide pour ne pas changer)' : '(Requis)' }}
                        </label>
                        <input type="password" name="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" {{ isset($user) ? '' : 'required' }}>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <a href="{{ route('admin.users.index') }}" class="text-gray-500 mr-4 mt-2">Annuler</a>
                    <button type="submit" class="bg-blue-800 text-white px-6 py-2 rounded shadow hover:bg-blue-900 transition">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>