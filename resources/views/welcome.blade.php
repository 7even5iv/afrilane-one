<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AFRILANE - Network Expert</title>
    
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('logo.png') }}" type="image/png">
    
    <!-- Fonts (Inter & Poppins) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4 { font-family: 'Poppins', sans-serif; }
        
        /* Bleu Afrilane Corporate */
        .text-afri { color: #1e3a8a; }
        .bg-afri { background-color: #1e3a8a; }
        .hover-bg-afri:hover { background-color: #172554; }
        
        /* Animation Flottante */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }
    </style>
</head>
<body class="bg-white text-slate-600 antialiased overflow-x-hidden">

    <!-- NAVBAR (Style Verre) -->
    <nav class="fixed w-full z-50 transition-all duration-300 bg-white/90 backdrop-blur-md border-b border-gray-100">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <!-- Logo -->
            <div class="flex items-center gap-3">
                <img src="{{ asset('logo.png') }}" class="h-10 w-auto" alt="Logo">
                <div class="hidden md:block">
                    <span class="text-xl font-bold text-slate-900 tracking-wide block leading-none">AFRILANE</span>
                    <span class="text-[10px] text-slate-500 uppercase tracking-[0.2em]">Afrilane Network Expert</span>
                </div>
            </div>
            
            <!-- Liens (Desktop) -->
            <div class="hidden md:flex items-center space-x-10 text-sm font-semibold text-slate-600">
                <a href="#expertise" class="hover:text-blue-800 transition">Expertise</a>
                <a href="#academy" class="hover:text-blue-800 transition">Formation</a>
                <a href="#chiffres" class="hover:text-blue-800 transition">Impact</a>
                <a href="#contact" class="hover:text-blue-800 transition">Contact</a>
            </div>

            <!-- CTA -->
            <div>
                @auth
                    <a href="{{ url('/dashboard') }}" class="bg-slate-900 text-white px-6 py-2.5 rounded shadow hover:bg-slate-800 transition text-sm font-bold">
                        Mon Espace
                    </a>
                @else
                    <a href="{{ route('login') }}" class="bg-afri text-white px-6 py-2.5 rounded shadow hover:bg-blue-900 transition text-sm font-bold flex items-center gap-2">
                        <i class="fas fa-lock text-xs"></i> Connexion
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <header class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 bg-slate-50 overflow-hidden">
        <!-- Décoration de fond -->
        <div class="absolute top-0 right-0 w-2/3 h-full bg-blue-100/30 -skew-x-12 translate-x-32"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                
                <!-- Texte -->
                <div class="lg:w-1/2" data-aos="fade-right">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-100 text-blue-800 text-xs font-bold uppercase tracking-wider mb-6">
                        <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                        Solution Unifiée V2.0
                    </div>
                    
                    <h1 class="text-5xl lg:text-6xl font-extrabold text-slate-900 leading-tight mb-6">
                        Maîtrisez vos <br>
                        <span class="text-afri">Infrastructures.</span>
                    </h1>
                    
                    <p class="text-lg text-slate-500 mb-8 leading-relaxed max-w-lg border-l-4 border-blue-200 pl-4">
                        AFRILANE ONE centralise la gestion technique de vos réseaux et le suivi pédagogique de vos ingénieurs. Une plateforme, zéro compromis.
                    </p>
                    
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('login') }}" class="px-8 py-4 bg-slate-900 text-white rounded font-bold shadow-lg hover:shadow-xl hover:-translate-y-1 transition duration-300">
                            Accéder au Portail
                        </a>
                        <a href="#contact" class="px-8 py-4 bg-white text-slate-700 border border-slate-300 rounded font-bold hover:bg-slate-100 transition duration-300">
                            Nous Contacter
                        </a>
                    </div>
                </div>

                <!-- Image Flottante -->
                <div class="lg:w-1/2 relative" data-aos="fade-left" data-aos-delay="200">
                    <div class="relative z-10 animate-float">
                        <img src="https://img.freepik.com/free-vector/server-room-concept-illustration_114360-2646.jpg" alt="Datacenter" class="rounded shadow-2xl border-8 border-white">
                    </div>
                    <!-- Ombre portée -->
                    <div class="absolute -bottom-10 left-10 right-10 h-10 bg-black/20 blur-xl rounded-[50%]"></div>
                </div>
            </div>
        </div>
    </header>

    <!-- CHIFFRES DYNAMIQUES (Le point fort pour la démo) -->
    <section id="chiffres" class="py-16 bg-slate-900 text-white relative">
        <div class="absolute inset-0 opacity-10" style="background-image: url('https://www.transparenttextures.com/patterns/cubes.png');"></div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                
                <div data-aos="zoom-in">
                    <div class="text-4xl font-bold text-blue-400 mb-2">{{ $count_etudiants }}</div>
                    <div class="text-xs uppercase tracking-widest text-slate-400">Étudiants Inscrits</div>
                </div>

                <div data-aos="zoom-in" data-aos-delay="100">
                    <div class="text-4xl font-bold text-blue-400 mb-2">{{ $count_clients }}</div>
                    <div class="text-xs uppercase tracking-widest text-slate-400">Entreprises Clientes</div>
                </div>

                <div data-aos="zoom-in" data-aos-delay="200">
                    <div class="text-4xl font-bold text-blue-400 mb-2">100%</div>
                    <div class="text-xs uppercase tracking-widest text-slate-400">Digitalisé</div>
                </div>

                <div data-aos="zoom-in" data-aos-delay="300">
                    <div class="text-4xl font-bold text-blue-400 mb-2">24/7</div>
                    <div class="text-xs uppercase tracking-widest text-slate-400">Monitoring</div>
                </div>

            </div>
        </div>
    </section>

    <!-- EXPERTISE (Cards Pro) -->
    <section id="expertise" class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-slate-900 mb-3">Nos Pôles d'Excellence</h2>
                <div class="w-24 h-1 bg-blue-900 mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Card 1 -->
                <div class="group p-8 bg-slate-50 hover:bg-white rounded border border-slate-100 hover:border-blue-200 hover:shadow-xl transition duration-300" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-blue-900 text-white flex items-center justify-center text-2xl mb-6 shadow-lg group-hover:scale-110 transition">
                        <i class="fas fa-server"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Infrastructure & Cloud</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Architecture réseaux complexe, virtualisation et sécurisation des données critiques pour les entreprises.
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="group p-8 bg-slate-50 hover:bg-white rounded border border-slate-100 hover:border-blue-200 hover:shadow-xl transition duration-300" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-blue-900 text-white flex items-center justify-center text-2xl mb-6 shadow-lg group-hover:scale-110 transition">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Afrilane Academy</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Centre de formation agréé. Cursus certifiants avec suivi de progression et QR Code d'accès dynamique.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="group p-8 bg-slate-50 hover:bg-white rounded border border-slate-100 hover:border-blue-200 hover:shadow-xl transition duration-300" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-blue-900 text-white flex items-center justify-center text-2xl mb-6 shadow-lg group-hover:scale-110 transition">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Solutions Digitales</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Développement d'ERP sur mesure comme <strong>Afrilane One</strong> pour digitaliser vos processus métiers.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION CONTACT (Fonctionnelle) -->
    <section id="contact" class="py-24 bg-slate-50 border-t border-slate-200">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row gap-12 max-w-6xl mx-auto">
                
                <!-- Info Contact -->
                <div class="lg:w-1/3 bg-slate-900 text-white p-10 rounded shadow-2xl" data-aos="fade-right">
                    <h3 class="text-2xl font-bold mb-6">Contactez-nous</h3>
                    <p class="text-blue-200 mb-8 text-sm">Nos équipes sont disponibles pour répondre à vos besoins techniques et pédagogiques.</p>
                    
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <i class="fas fa-map-marker-alt text-blue-400 mt-1"></i>
                            <div>
                                <p class="font-bold text-sm">Siège Social</p>
                                <p class="text-xs text-slate-400">Maetur-Biteng, Yaoundé, Cameroun</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <i class="fas fa-phone text-blue-400 mt-1"></i>
                            <div>
                                <p class="font-bold text-sm">Téléphone</p>
                                <p class="text-xs text-slate-400">(+237) 699 00 00 00</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <i class="fas fa-envelope text-blue-400 mt-1"></i>
                            <div>
                                <p class="font-bold text-sm">Email</p>
                                <p class="text-xs text-slate-400">contact@afrilane.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Formulaire -->
                <div class="lg:w-2/3" data-aos="fade-left">
                    <div class="bg-white p-10 rounded shadow-sm border border-slate-200">
                        <h3 class="text-2xl font-bold text-slate-800 mb-6">Envoyer un message</h3>
                        
                        @if(session('success'))
                            <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 text-green-700 text-sm">
                                <p class="font-bold">Message envoyé !</p>
                                <p>{{ session('success') }}</p>
                            </div>
                        @endif

                        <form action="{{ route('contact.send') }}" method="POST" class="space-y-6">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nom Complet</label>
                                    <input type="text" name="nom" class="w-full bg-slate-50 border border-slate-200 rounded p-3 text-sm focus:border-blue-900 focus:ring-1 focus:ring-blue-900 outline-none transition" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Email Pro</label>
                                    <input type="email" name="email" class="w-full bg-slate-50 border border-slate-200 rounded p-3 text-sm focus:border-blue-900 focus:ring-1 focus:ring-blue-900 outline-none transition" required>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Message</label>
                                <textarea name="contenu" rows="4" class="w-full bg-slate-50 border border-slate-200 rounded p-3 text-sm focus:border-blue-900 focus:ring-1 focus:ring-blue-900 outline-none transition" required></textarea>
                            </div>
                            <button type="submit" class="bg-blue-900 text-white px-8 py-3 rounded font-bold hover:bg-slate-800 transition shadow-lg text-sm w-full md:w-auto">
                                Envoyer la demande
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-slate-950 text-slate-500 py-8 border-t border-slate-900 text-xs">
        <div class="container mx-auto px-6 flex flex-col md:flex-row justify-between items-center">
            <div class="flex items-center gap-2 mb-4 md:mb-0">
                <img src="{{ asset('logo.png') }}" class="h-6 w-auto grayscale opacity-50" alt="Logo">
                <span>&copy; {{ date('Y') }} AFRILANE. Tous droits réservés.</span>
            </div>
            <div class="flex space-x-6">
                <a href="#" class="hover:text-white transition">Mentions Légales</a>
                <a href="#" class="hover:text-white transition">Politique de Confidentialité</a>
            </div>
        </div>
    </footer>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, duration: 800 });
    </script>
</body>
</html>