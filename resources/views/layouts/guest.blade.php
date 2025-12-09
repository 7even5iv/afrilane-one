<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Connexion - AFRILANE ONE</title>

    <!-- Fonts Pro (Inter) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome (Icônes) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="icon" href="{{ asset('logo.png') }}" type="image/png">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Bleu Afrilane (Bleu Nuit Profond) */
        .bg-afri-blue { background-color: #1e3a8a; } 
    </style>
</head>
<body class="font-sans antialiased text-gray-900 bg-white">

    <div class="min-h-screen w-full flex">
        
        <!-- 1. CÔTÉ GAUCHE (Design & Branding) -->
        <!-- "hidden lg:flex" signifie : Caché sur mobile, Visible sur Grand Écran -->
        <div class="hidden lg:flex w-1/2 bg-afri-blue items-center justify-center relative overflow-hidden">
            
            <!-- Fond technologique subtil (Décoration) -->
            <div class="absolute inset-0 opacity-10 pointer-events-none">
                <!-- Grande icône réseau en fond -->
                <i class="fas fa-network-wired text-white text-[25rem] absolute -bottom-24 -left-24"></i>
                <!-- Icône sécurité en haut à droite -->
                <i class="fas fa-shield-alt text-white text-[10rem] absolute top-10 right-10 opacity-50"></i>
            </div>

            <!-- Contenu Central Gauche -->
            <div class="relative z-10 text-center px-12">
                <!-- Logo encerclé -->
                <div class="bg-white p-6 rounded-full shadow-2xl inline-flex items-center justify-center mb-8 h-40 w-40">
                    <img src="{{ asset('logo.png') }}" alt="Logo Afrilane" class="max-h-24 w-auto">
                </div>
                
                <h1 class="text-4xl font-bold text-white tracking-tight mb-2">AFRILANE</h1>
                <p class="text-blue-200 text-lg uppercase tracking-[0.2em] font-semibold">Afriland Network Expert</p>
                
                <!-- Petit trait de séparation -->
                <div class="mt-8 h-1 w-24 bg-white mx-auto rounded opacity-50"></div>
                
                <p class="mt-8 text-blue-100 text-sm leading-relaxed max-w-sm mx-auto">
                    Bienvenue sur le portail unifié. <br>
                    Gestion technique et académique sécurisée.
                </p>
            </div>
        </div>

        <!-- 2. CÔTÉ DROIT (Formulaire) -->
        <!-- Prend tout l'espace sur mobile (w-full), moitié sur PC (lg:w-1/2) -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-gray-50">
            <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-lg border border-gray-100">
                
                <!-- En-tête Mobile (Visible UNIQUEMENT sur mobile) -->
                <div class="text-center mb-8">
                    <!-- Logo mobile -->
                    <div class="lg:hidden flex justify-center mb-6">
                        <div class="bg-afri-blue p-3 rounded-lg shadow-md">
                            <img src="{{ asset('logo.png') }}" alt="Logo" class="h-12 w-auto bg-white rounded p-1">
                        </div>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-800">Connexion</h2>
                    <p class="text-sm text-gray-500 mt-2">Veuillez vous identifier pour continuer.</p>
                </div>

                <!-- C'est ici que Laravel injecte les champs Email/Password -->
                {{ $slot }}

                <!-- Pied de page discret -->
                <div class="mt-8 pt-6 border-t border-gray-100 text-center text-xs text-gray-400">
                    <p>&copy; {{ date('Y') }} Afriland Network Expert.</p>
                </div>
            </div>
        </div>

    </div>

</body>
</html>