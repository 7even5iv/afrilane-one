<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>AFRILANE ONE</title>

    <!-- Fonts Pro (Inter) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="icon" href="{{ asset('logo.png') }}" type="image/png">

    <!-- Scripts (Alpine.js est inclus ici via app.js ou CDN pour la sécurité) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-afri-blue { background-color: #1e3a8a; } /* Bleu Nuit */
    </style>
</head>
<body class="bg-gray-50 text-gray-700 antialiased">

    <!-- x-data initialise la variable "sidebarOpen" à false (fermé sur mobile) -->
    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex flex-col md:flex-row">
        
        <!-- 1. EN-TÊTE MOBILE (Visible uniquement sur petit écran) -->
        <div class="md:hidden bg-blue-900 text-white flex justify-between items-center p-4 shadow-md z-40 relative">
            <div class="font-bold text-xl flex items-center">
                <!-- Petit logo mobile -->
                <img src="{{ asset('logo.png') }}" class="h-8 w-auto mr-2 bg-white rounded p-1" alt="Logo">
                AFRILANE
            </div>
            <!-- Bouton Hamburger -->
            <button @click="sidebarOpen = !sidebarOpen" class="focus:outline-none">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>

        <!-- 2. OVERLAY (Fond noir transparent quand le menu est ouvert sur mobile) -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" 
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-black bg-opacity-50 z-30 md:hidden">
        </div>

        <!-- 3. SIDEBAR (Menu Latéral) -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-40 w-64 bg-afri-blue text-white transition-transform duration-300 ease-in-out md:translate-x-0 md:static md:inset-0 shadow-2xl flex flex-col">
            
            <!-- Logo Area (Desktop) -->
            <div class="h-20 flex items-center justify-center border-b border-blue-800 bg-blue-950">
                <div class="bg-white p-2 rounded shadow-lg">
                    <img src="{{ asset('logo.png') }}" alt="Afrilane Logo" class="h-10 w-auto">
                </div>
            </div>

            <!-- Menu Links -->
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <p class="px-4 text-xs font-semibold text-blue-300 uppercase tracking-wider mb-2">Navigation</p>
                
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 bg-blue-800 text-white rounded-md border-l-4 border-white transition">
                    <i class="fas fa-th-large w-6"></i>
                    <span class="font-medium">Tableau de Bord</span>
                </a>

                <!-- SECTION ADMINISTRATION (AJOUTÉ ICI) -->
                @if(Auth::user()->role === 'admin')
                    <p class="px-4 text-xs font-semibold text-blue-300 uppercase tracking-wider mt-6 mb-2">Administration</p>
                    
                    <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 text-blue-100 hover:bg-blue-800 rounded-md transition">
                        <i class="fas fa-users w-6"></i>
                        <span>Utilisateurs</span>
                    </a>
                    
                    <a href="{{ route('admin.clients.index') }}" class="flex items-center px-4 py-3 text-blue-100 hover:bg-blue-800 rounded-md transition">
                        <i class="fas fa-building w-6"></i>
                        <span>Clients</span>
                    </a>
                @endif

                <!-- SECTION TECHNICIEN -->
                @if(Auth::user()->role === 'technicien')
                    <a href="#" class="flex items-center px-4 py-3 text-blue-100 hover:bg-blue-800 rounded-md transition">
                        <i class="fas fa-tools w-6"></i>
                        <span>Interventions</span>
                    </a>
                @endif

                <!-- SECTION ÉTUDIANT -->
                @if(Auth::user()->role === 'etudiant')
                    <a href="#" class="flex items-center px-4 py-3 text-blue-100 hover:bg-blue-800 rounded-md transition">
                        <i class="fas fa-graduation-cap w-6"></i>
                        <span>Ma Formation</span>
                    </a>
                @endif

                <p class="px-4 text-xs font-semibold text-blue-300 uppercase tracking-wider mt-6 mb-2">Compte</p>
                
                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 text-blue-100 hover:bg-blue-800 rounded-md transition">
                    <i class="fas fa-user w-6"></i>
                    <span>Profil</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-4 py-3 text-blue-200 hover:text-white hover:bg-red-600/20 rounded-md transition">
                        <i class="fas fa-sign-out-alt w-6"></i>
                        <span>Déconnexion</span>
                    </button>
                </form>
            </nav>

            <div class="p-4 border-t border-blue-800 bg-blue-900 text-xs text-center text-blue-300">
                AFRILANE V1.0 Mobile Ready
            </div>
        </aside>

        <!-- 4. MAIN CONTENT -->
        <div class="flex-1 flex flex-col overflow-hidden">
            
            <!-- Topbar (PC Only) -->
            <header class="hidden md:flex h-20 bg-white border-b border-gray-200 items-center justify-between px-8 sticky top-0 z-20">
                <h2 class="font-bold text-2xl text-gray-800">
                    {{ $header ?? 'AFRILANE ONE' }}
                </h2>

                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <div class="text-sm font-bold text-gray-700">{{ Auth::user()->name }}</div>
                        <div class="text-xs text-gray-500 uppercase font-semibold">
                            {{ Auth::user()->role }}
                        </div>
                    </div>
                    <div class="h-10 w-10 rounded bg-gray-100 flex items-center justify-center text-blue-900 font-bold border border-gray-200">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </header>

            <!-- Contenu de la page -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-4 md:p-8">
                {{ $slot }}
            </main>
        </div>

    </div>
</body>
</html>