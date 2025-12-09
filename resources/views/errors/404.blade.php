<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Page Introuvable - AFRILANE</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">
    <div class="text-center">
        <h1 class="text-9xl font-bold text-blue-200">404</h1>
        <h2 class="text-3xl font-bold text-gray-800 mt-4">Oups ! Page introuvable.</h2>
        <p class="text-gray-500 mt-2 mb-8">Le lien que vous essayez d'atteindre n'existe pas ou a été déplacé.</p>
        
        <a href="{{ url('/dashboard') }}" class="bg-blue-900 text-white px-6 py-3 rounded font-bold hover:bg-blue-800 transition shadow-lg">
            Retour au Tableau de Bord
        </a>
    </div>
</body>
</html>