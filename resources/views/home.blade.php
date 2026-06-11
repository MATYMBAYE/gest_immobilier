<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SenHabita — Immobilier  au Sénégal</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">

    @include('components.header')

    {{-- Hero Section --}}
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden"
             style="background: linear-gradient(135deg, #14204d 0%, #1e3a8a 50%, #0f172a 100%);">
        <div class="absolute inset-0 opacity-10"
             style="background-image: url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=1920'); background-size:cover; background-position:center;"></div>
        <div class="relative z-10 text-center px-6 max-w-4xl mx-auto pt-24">
            <span class="inline-block bg-[#FED9B7]/20 text-[#FED9B7] text-sm font-medium px-4 py-2 rounded-full mb-6 border border-[#FED9B7]/30">
                🏡 Immobilier  au Sénégal
            </span>
            <h1 class="text-5xl md:text-7xl font-bold text-white leading-tight mb-6">
                Trouvez votre
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#FED9B7] to-[#f7b79c]">
                    bien idéal
                </span>
            </h1>
            <p class="text-xl text-white/70 mb-10 max-w-2xl mx-auto">
                Villas, appartements, terrains et bureaux à Dakar et dans tout le Sénégal.
                Votre agence intelligente pour acheter, vendre ou louer.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('login') }}"
                   class="bg-gradient-to-r from-[#FED9B7] to-[#f7b79c] text-[#14204d] font-bold px-8 py-4 rounded-xl hover:opacity-90 transition shadow-xl">
                    <i class="fas fa-search mr-2"></i>Rechercher un bien
                </a>
                <a href="{{ route('login') }}"
                   class="border-2 border-white/30 text-white font-semibold px-8 py-4 rounded-xl hover:bg-white/10 transition">
                    <i class="fas fa-info-circle mr-2"></i>En savoir plus
                </a>
            </div>
        </div>
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
            <i class="fas fa-chevron-down text-white/40 text-2xl"></i>
        </div>
    </section>

    {{-- Stats --}}
    <section class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                @foreach([['500+','Biens disponibles','fa-building','text-blue-600'],['200+','Clients satisfaits','fa-users','text-emerald-600'],['50+','Agents experts','fa-user-tie','text-purple-600'],['10+','Années d\'expérience','fa-star','text-amber-500']] as $s)
                <div class="p-6">
                    <i class="fas {{ $s[2] }} text-3xl {{ $s[3] }} mb-3"></i>
                    <h3 class="text-3xl font-bold text-slate-800">{{ $s[0] }}</h3>
                    <p class="text-slate-500 text-sm mt-1">{{ $s[1] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Services --}}
    <section class="py-20 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center mb-14">
                <h2 class="text-4xl font-bold text-slate-800 mb-4">Nos Services</h2>
                <p class="text-slate-500 max-w-xl mx-auto">Une plateforme complète pour tous vos besoins immobiliers</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach([
                    ['fa-home','Achat & Vente','Accompagnement complet pour l\'achat et la vente de biens immobiliers.','bg-blue-100 text-blue-600'],
                    ['fa-key','Location','Trouvez rapidement le bien à louer qui correspond à votre budget.','bg-emerald-100 text-emerald-600'],
                    ['fa-chart-line','Investissement','Conseils experts pour optimiser votre investissement immobilier.','bg-purple-100 text-purple-600'],
                    ['fa-map-marked-alt','Géolocalisation','Visualisez tous nos biens sur une carte interactive.','bg-amber-100 text-amber-600'],
                    ['fa-camera','Photos HD','Galerie photos haute définition pour chaque bien.','bg-pink-100 text-pink-600'],
                    ['fa-headset','Support 24/7','Notre équipe est disponible pour répondre à toutes vos questions.','bg-indigo-100 text-indigo-600'],
                ] as $s)
                <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-md transition border border-gray-100">
                    <div class="w-12 h-12 {{ $s[3] }} rounded-xl flex items-center justify-center mb-4">
                        <i class="fas {{ $s[0] }} text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-800 mb-2">{{ $s[1] }}</h3>
                    <p class="text-slate-500 text-sm">{{ $s[2] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-20 bg-gradient-to-r from-[#14204d] to-[#1e3a8a]">
        <div class="max-w-3xl mx-auto px-6 text-center">
            <h2 class="text-4xl font-bold text-white mb-4">Prêt à commencer ?</h2>
            <p class="text-white/70 mb-8 text-lg">Connectez-vous pour accéder à votre espace personnalisé.</p>
            <a href="{{ route('login') }}"
               class="inline-block bg-gradient-to-r from-[#FED9B7] to-[#f7b79c] text-[#14204d] font-bold px-10 py-4 rounded-xl hover:opacity-90 transition text-lg shadow-xl">
                <i class="fas fa-sign-in-alt mr-2"></i>Se connecter
            </a>
        </div>
    </section>

    {{-- Footer --}}
    @include('components.footer')

</body>
</html>
