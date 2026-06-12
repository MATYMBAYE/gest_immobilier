<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SenHabita — Immobilier au Sénégal</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">

    @include('components.header')

    
    
    
    {{-- ===== HERO avec carrousel d'images défilantes ===== --}}
     <section class="relative min-h-screen flex items-center justify-center overflow-hidden">

        {{-- Slides --}}
        <div class="absolute inset-0">
            @php
                $slides = [
                    'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=1920&q=80', // villa moderne
                    'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=1920&q=80',  // maison luxe piscine
                    'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1920&q=80',  // appartement moderne
                    'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1920&q=80',  // intérieur villa
                ];
            @endphp
            @foreach($slides as $i => $slide)
            <div class="hero-slide absolute inset-0 transition-opacity duration-1000 {{ $i === 0 ? 'opacity-100' : 'opacity-0' }}"
                 style="background-image: linear-gradient(135deg, rgba(20,32,77,0.75) 0%, rgba(30,58,138,0.6) 50%, rgba(15,23,42,0.8) 100%), url('{{ $slide }}');
                        background-size: cover; background-position: center;">
            </div>
            @endforeach
        </div>

        <div class="relative z-10 text-center px-6 max-w-4xl mx-auto pt-24">
            <span class="inline-block bg-[#FED9B7]/20 text-[#FED9B7] text-sm font-medium px-4 py-2 rounded-full mb-6 border border-[#FED9B7]/30">
                🏡 Immobilier au Sénégal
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

        {{-- Indicateurs de slide --}}
        <div class="absolute bottom-20 left-1/2 -translate-x-1/2 flex gap-2 z-10">
            @foreach($slides as $i => $slide)
            <span class="hero-dot w-2.5 h-2.5 rounded-full transition-all duration-300 {{ $i === 0 ? 'bg-[#FED9B7] w-8' : 'bg-white/40' }}"></span>
            @endforeach
        </div>

        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce z-10">
            <i class="fas fa-chevron-down text-white/40 text-2xl"></i>
        </div>
    </section>

    {{-- ====================================================== --}}
    {{-- HERO — RECHERCHE                                       --}}
    {{-- ====================================================== --}}
    <section class="relative py-24 overflow-hidden" style="background: linear-gradient(135deg, #14204d 0%, #1e3a8a 50%, #0f172a 100%);">
        <div class="absolute top-20 left-20 w-96 h-96 bg-[#FED9B7] rounded-full blur-3xl opacity-20 animate-pulse-slow"></div>
        <div class="absolute bottom-20 right-20 w-[500px] h-[500px] bg-[#f7b79c] rounded-full blur-3xl opacity-15 animate-pulse-slow"></div>

        <div class="container mx-auto px-6 relative z-10">

            {{-- Stats --}}
            <div class="flex flex-wrap justify-center gap-6 mb-12 fade-up opacity-0">
                @foreach([['fa-arrow-trend-up','500+','Propriétés vendues'],['fa-award','15 ans','D\'expérience'],['fa-users','98%','Clients satisfaits']] as $s)
                <div class="flex items-center gap-3 bg-white/10 backdrop-blur-md px-6 py-3 rounded-2xl border border-white/20 hover:bg-white/20 transition-all">
                    <i class="fas {{ $s[0] }} text-[#FED9B7] text-xl"></i>
                    <div class="text-left">
                        <p class="text-2xl font-bold text-white leading-none">{{ $s[1] }}</p>
                        <p class="text-sm text-white/80">{{ $s[2] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Titre --}}
            <div class="max-w-5xl mx-auto text-center mb-12 fade-up opacity-0">
                <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md px-4 py-2 rounded-full border border-white/20 mb-6">
                    <i class="fas fa-wand-magic-sparkles text-[#FED9B7] text-sm"></i>
                    <span class="text-sm text-white/90 font-medium">Immobilier Premium au Sénégal</span>
                </div>

                <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold text-white leading-tight mb-6">
                    Trouvez la propriété
                    <span class="block text-shimmer bg-gradient-to-r from-[#FED9B7] via-[#f7b79c] to-[#FED9B7] text-transparent bg-clip-text">
                        de vos rêves
                    </span>
                </h1>

                <p class="text-lg md:text-2xl text-white/90 max-w-3xl mx-auto font-light">
                    Expertise immobilière, accompagnement personnalisé et service d'excellence pour concrétiser vos projets
                </p>
            </div>

            {{-- Formulaire de recherche --}}
            <div class="max-w-6xl mx-auto fade-up opacity-0">
                <form action="{{ route('login') }}" class="relative bg-white/10 backdrop-blur-2xl rounded-3xl shadow-2xl p-6 md:p-10 border border-white/20 hover:border-[#FED9B7]/50 transition-all duration-500">

                    {{-- Toggle Acheter / Louer --}}
                    <div class="flex gap-4 mb-8 justify-center relative z-10">
                        <button type="button" data-tab="vente" class="search-tab relative px-8 py-4 rounded-2xl font-bold transition-all duration-300 text-[#14204d] bg-gradient-to-r from-[#FED9B7] to-[#f7b79c]">
                            <span class="relative z-10 text-lg">Acheter</span>
                        </button>
                        <button type="button" data-tab="location" class="search-tab relative px-8 py-4 rounded-2xl font-bold transition-all duration-300 text-white/70 hover:text-white bg-white/5">
                            <span class="relative z-10 text-lg">Louer</span>
                        </button>
                    </div>

                    {{-- Champs --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6 relative z-10">
                        <div class="relative group">
                            <i class="fas fa-location-dot absolute left-4 top-1/2 -translate-y-1/2 text-[#FED9B7] z-10"></i>
                            <select class="w-full pl-12 pr-10 py-4 bg-white/10 backdrop-blur-md border-2 border-white/20 rounded-2xl focus:outline-none focus:border-[#FED9B7] transition-all appearance-none text-white font-medium hover:bg-white/20 cursor-pointer">
                                <option class="bg-[#14204d] text-white">Ville, quartier...</option>
                                <option class="bg-[#14204d] text-white">Dakar</option>
                                <option class="bg-[#14204d] text-white">Mbour</option>
                                <option class="bg-[#14204d] text-white">Saint-Louis</option>
                                <option class="bg-[#14204d] text-white">Ziguinchor</option>
                            </select>
                            <i class=" mx-3fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-[#FED9B7] pointer-events-none z-10"></i>
                        </div>

                        <div class="relative group">
                            <i class="fas fa-house absolute left-4 top-1/2 -translate-y-1/2 text-[#FED9B7] z-10"></i>
                            <select class="w-full pl-12 pr-10 py-4 bg-white/10 backdrop-blur-md border-2 border-white/20 rounded-2xl focus:outline-none focus:border-[#FED9B7] transition-all appearance-none text-white font-medium hover:bg-white/20 cursor-pointer">
                                <option class="bg-[#14204d] text-white">Type de bien</option>
                                <option class="bg-[#14204d] text-white">Appartement</option>
                                <option class="bg-[#14204d] text-white">Villa</option>
                                <option class="bg-[#14204d] text-white">Studio</option>
                                <option class="bg-[#14204d] text-white">Commercial</option>
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-[#FED9B7] pointer-events-none z-10"></i>
                        </div>

                        <div class="relative group">
                            <i class="fas fa-sack-dollar absolute left-4 top-1/2 -translate-y-1/2 text-[#FED9B7] z-10"></i>
                            <select class="w-full pl-12 pr-10 py-4 bg-white/10 backdrop-blur-md border-2 border-white/20 rounded-2xl focus:outline-none focus:border-[#FED9B7] transition-all appearance-none text-white font-medium hover:bg-white/20 cursor-pointer">
                                <option class="bg-[#14204d] text-white">Budget</option>
                                <option class="bg-[#14204d] text-white">0 - 50M FCFA</option>
                                <option class="bg-[#14204d] text-white">50M - 100M FCFA</option>
                                <option class="bg-[#14204d] text-white">100M - 200M FCFA</option>
                                <option class="bg-[#14204d] text-white">Plus de 200M FCFA</option>
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-[#FED9B7] pointer-events-none z-10"></i>
                        </div>

                        <button type="submit" class="relative overflow-hidden bg-gradient-to-r from-[#FED9B7] to-[#f7b79c] text-[#14204d] px-8 py-4 rounded-2xl font-bold shadow-lg hover:shadow-2xl transition-all flex items-center justify-center gap-3 group hover:scale-105">
                            <i class="fas fa-magnifying-glass group-hover:rotate-90 transition-transform duration-300"></i>
                            <span class="text-lg">Rechercher</span>
                        </button>
                    </div>

                    {{-- Recherches populaires --}}
                    <div class="flex flex-wrap gap-3 justify-center items-center relative z-10">
                        <span class="text-white/70 text-sm">Recherches populaires :</span>
                        @foreach(['Villa Almadies','Appartement Mermoz','Maison Fann'] as $term)
                        <span class="px-4 py-2 bg-white/5 backdrop-blur-sm border border-white/20 rounded-full text-white/90 text-sm hover:bg-white/10 hover:scale-105 transition-all cursor-pointer">{{ $term }}</span>
                        @endforeach
                    </div>
                </form>
            </div>
        </div>
    </section>

    {{-- ====================================================== --}}
    {{-- SERVICES                                                --}}
    {{-- ====================================================== --}}
    <section class="py-24 bg-gradient-to-b from-[#fef9f8] to-[#fffbea]">
        <div class="container mx-auto px-6">
            <div class="text-center mb-20 fade-up opacity-0">
                <h2 class="text-4xl md:text-5xl font-bold text-[#14204d] mb-4">Nos Services</h2>
                <p class="text-xl text-[#14204d]/80 max-w-2xl mx-auto">Un accompagnement complet pour tous vos projets immobiliers</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach([
                    ['fa-bag-shopping','Vendre votre bien','Estimation gratuite, visibilité maximale et accompagnement jusqu\'à la vente finale.','from-[#14204d] to-[#1c2a6b]'],
                    ['fa-key','Acheter un bien','Large sélection de propriétés et conseils d\'experts pour votre projet d\'achat.','from-[#f7b79c] to-[#FED9B7]'],
                    ['fa-house','Louer un bien','Trouvez votre location idéale avec notre portefeuille diversifié de biens.','from-[#14204d] to-[#1c2a6b]'],
                    ['fa-arrow-trend-up','Estimation gratuite','Évaluez la valeur de votre bien en quelques minutes avec nos experts.','from-[#f7b79c] to-[#FED9B7]'],
                ] as $i => $s)
                <div class="fade-up opacity-0 bg-white rounded-2xl p-8 shadow-sm border border-gray-100 group hover:-translate-y-2 hover:shadow-xl transition-all duration-500" style="animation-delay: {{ $i * 0.15 }}s">
                    <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-br {{ $s[3] }} flex items-center justify-center shadow-xl transition-transform duration-500 group-hover:scale-110 group-hover:shadow-[0_20px_60px_rgba(254,217,183,0.4)]">
                        <i class="fas {{ $s[0] }} text-3xl text-white transition-transform duration-500 group-hover:rotate-12"></i>
                    </div>
                    <h3 class="text-xl font-bold text-[#14204d] mb-3 text-center">{{ $s[1] }}</h3>
                    <p class="text-[#14204d]/70 leading-relaxed text-center">{{ $s[2] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ====================================================== --}}
    {{-- BIENS EN VEDETTE                                        --}}
    {{-- ====================================================== --}}
    <section class="py-20 bg-gradient-to-br from-gray-50 via-white to-[#fef9f8]">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 fade-up opacity-0">
                <h2 class="text-4xl md:text-6xl text-[#14204d] font-bold mb-4 tracking-tight">
                    Biens en <span class="bg-gradient-to-r from-[#FED9B7] via-[#f7b79c] to-[#fef9f8] text-transparent bg-clip-text">Vedette</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">Découvrez notre sélection de propriétés d'exception au Sénégal</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                @php
                    $featured = [
                        ['img'=>'https://images.unsplash.com/photo-1613977257363-707ba9348227?w=800&h=600&fit=crop','title'=>'Villa moderne avec piscine','badge'=>'Coup de cœur','badgeColor'=>'from-rose-500 to-pink-600','status'=>'À vendre','statusColor'=>'from-blue-500 to-blue-600','price'=>'185 000 000','location'=>'Almadies','beds'=>5,'baths'=>3,'area'=>220],
                        ['img'=>'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800&h=600&fit=crop','title'=>'Appartement standing','badge'=>'Exclusif','badgeColor'=>'from-purple-500 to-indigo-600','status'=>'À vendre','statusColor'=>'from-blue-500 to-blue-600','price'=>'85 000 000','location'=>'Dakar Plateau','beds'=>3,'baths'=>2,'area'=>95],
                        ['img'=>'https://images.unsplash.com/photo-1536376072261-38c75010e6c9?w=800&h=600&fit=crop','title'=>'Studio moderne centre-ville','badge'=>'Nouveau','badgeColor'=>'from-emerald-500 to-teal-600','status'=>'À louer','statusColor'=>'from-orange-500 to-orange-600','price'=>'250 000','location'=>'Mermoz','beds'=>1,'baths'=>1,'area'=>32,'mois'=>true],
                        ['img'=>'https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=800&h=600&fit=crop','title'=>'Maison familiale avec jardin','badge'=>'Nouveau','badgeColor'=>'from-emerald-500 to-teal-600','status'=>'À vendre','statusColor'=>'from-blue-500 to-blue-600','price'=>'120 000 000','location'=>'Ngor','beds'=>4,'baths'=>2,'area'=>150],
                    ];
                @endphp

                @foreach($featured as $i => $p)
                <div class="fade-up opacity-0 group bg-white rounded-3xl overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-500 flex flex-col" style="animation-delay: {{ $i * 0.1 }}s">
                    <div class="relative h-56 overflow-hidden">
                        <img src="{{ $p['img'] }}" alt="{{ $p['title'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                        <div class="absolute top-4 left-4 flex flex-col gap-2">
                            <span class="bg-gradient-to-r {{ $p['badgeColor'] }} text-white px-4 py-1.5 rounded-full text-xs font-bold shadow-lg">{{ $p['badge'] }}</span>
                            <span class="bg-gradient-to-r {{ $p['statusColor'] }} text-white px-4 py-1.5 rounded-full text-xs font-bold shadow-lg">{{ $p['status'] }}</span>
                        </div>

                        <button class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm p-2.5 rounded-full hover:bg-white hover:scale-110 transition-all shadow-lg favorite-btn">
                            <i class="far fa-heart text-gray-600"></i>
                        </button>
                    </div>

                    <div class="p-6 flex flex-col flex-1">
                        <div class="mb-3">
                            <span class="text-2xl font-bold text-[#14204d]">{{ $p['price'] }} F CFA</span>
                            @if(!empty($p['mois']))<span class="text-lg text-[#14204d]">/mois</span>@endif
                        </div>

                        <h3 class="text-lg font-bold text-[#14204d] mb-3 group-hover:text-[#f7b79c] transition-colors line-clamp-2 min-h-[3.5rem] flex items-start">
                            {{ $p['title'] }}
                        </h3>

                        <p class="text-gray-600 text-sm mb-4 flex items-center gap-2">
                            <i class="fas fa-location-dot text-[#FED9B7]"></i> {{ $p['location'] }}
                        </p>

                        <div class="flex items-center gap-5 text-gray-600 text-sm mb-6">
                            <div class="flex items-center gap-1.5"><i class="fas fa-bed text-[#FED9B7]"></i><span class="font-medium">{{ $p['beds'] }}</span></div>
                            <div class="flex items-center gap-1.5"><i class="fas fa-bath text-[#FED9B7]"></i><span class="font-medium">{{ $p['baths'] }}</span></div>
                            <div class="flex items-center gap-1.5"><i class="fas fa-expand text-[#FED9B7]"></i><span class="font-medium">{{ $p['area'] }}m²</span></div>
                        </div>

                        <a href="{{ route('login') }}" class="mt-auto w-full text-center bg-gradient-to-r from-[#FED9B7] to-[#f7b79c] text-[#14204d] py-3 rounded-xl font-bold shadow-md hover:shadow-lg hover:scale-[1.02] transition-all">
                            Voir les détails
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center fade-up opacity-0">
                <a href="{{ route('login') }}" class="inline-block bg-gradient-to-r from-[#FED9B7] to-[#f7b79c] text-[#14204d] px-8 py-4 rounded-2xl font-bold shadow-lg hover:shadow-xl hover:scale-105 transition-all">
                    Voir tous les biens
                </a>
            </div>
        </div>
    </section>

    {{-- ====================================================== --}}
    {{-- COMMENT ÇA MARCHE                                       --}}
    {{-- ====================================================== --}}
    <section class="py-24 bg-gradient-to-b from-[#fef9f8] to-[#fffbea]">
        <div class="container mx-auto px-6">
            <div class="text-center mb-20 fade-up opacity-0">
                <h2 class="text-4xl md:text-5xl font-bold text-[#14204d] mb-4">Comment ça marche ?</h2>
                <p class="text-xl text-[#14204d]/80 max-w-2xl mx-auto">Un processus simple et transparent pour réaliser votre projet immobilier</p>
            </div>

            <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
                @foreach([
                    ['fa-magnifying-glass','Recherche et sélection','Définissez vos critères et explorez notre catalogue de propriétés soigneusement sélectionnées.'],
                    ['fa-file-lines','Visites et évaluation','Organisez des visites et bénéficiez de nos conseils d\'experts pour évaluer chaque bien.'],
                    ['fa-key','Négociation et contrat','Nous vous accompagnons dans la négociation et la préparation de tous les documents.'],
                    ['fa-circle-check','Finalisation','Signature et remise des clés — votre nouveau départ en toute sérénité.'],
                ] as $i => $step)
                <div class="fade-up opacity-0 bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center relative group hover:-translate-y-2 transition-all duration-500" style="animation-delay: {{ $i * 0.15 }}s">
                    @if($i < 3)
                    <div class="hidden lg:block absolute top-1/2 left-full w-full h-1 bg-[#FED9B7] -translate-y-1/2 z-0 rounded-full"></div>
                    @endif

                    <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-[#FED9B7] flex items-center justify-center shadow-2xl group-hover:scale-110 transition-transform duration-500 relative z-10">
                        <i class="fas {{ $step[0] }} text-3xl text-white transition-transform duration-500 group-hover:rotate-12"></i>
                    </div>

                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 w-10 h-10 rounded-full bg-[#14204d] text-white flex items-center justify-center font-bold shadow-lg z-10">
                        {{ $i + 1 }}
                    </div>

                    <h3 class="text-xl font-bold text-[#14204d] mb-3">{{ $step[1] }}</h3>
                    <p class="text-[#14204d]/70 leading-relaxed">{{ $step[2] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ====================================================== --}}
    {{-- TÉMOIGNAGES                                             --}}
    {{-- ====================================================== --}}
    <section class="py-24 bg-gradient-to-b from-[#f7f7f9] via-[#faf9f5] to-[#fffbea] relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-t from-yellow-100/20 via-transparent to-transparent pointer-events-none"></div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center mb-16 fade-up opacity-0">
                <h2 class="text-4xl md:text-5xl font-bold text-[#14204d] mb-4">Témoignages Clients</h2>
                <p class="text-lg text-[#14204d] max-w-2xl mx-auto">Leur confiance est notre plus belle réussite.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 max-w-6xl mx-auto">
                @php
                    $testimonials = [
                        ['name'=>'Aminata Diop','role'=>'Propriétaire à Dakar','img'=>'https://images.pexels.com/photos/1181686/pexels-photo-1181686.jpeg?auto=compress&cs=tinysrgb&w=200','rating'=>5,'text'=>"SenHabita m'a aidée à vendre ma maison en un temps record. Une équipe professionnelle, humaine et à l'écoute. Je suis ravie du service et du suivi personnalisé !"],
                        ['name'=>'Cheikh Ndiaye','role'=>'Investisseur immobilier','img'=>'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&q=80','rating'=>4,'text'=>"J'ai pu investir dans un immeuble locatif à Dakar grâce à leurs conseils. Une vraie expertise locale et un accompagnement transparent à chaque étape."],
                        ['name'=>'Fatou Sow','role'=>'Locataire à Mermoz','img'=>'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=200&q=80','rating'=>5,'text'=>"Trouver un appartement n'a jamais été aussi simple. SenHabita m'a trouvé un logement moderne et bien situé en moins d'une semaine !"],
                        ['name'=>'Mamadou Ba','role'=>'Acheteur de résidence','img'=>'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=200&q=80','rating'=>5,'text'=>"Une expérience haut de gamme du début à la fin. L'équipe a compris mes besoins et a trouvé exactement le bien que je recherchais."],
                        ['name'=>'Awa Cissé','role'=>'Investisseuse à Thiès','img'=>'https://images.unsplash.com/photo-1517841905240-472988babdf9?w=200&q=80','rating'=>4,'text'=>"Très bon accompagnement pour mon premier projet d'investissement. J'ai apprécié la disponibilité et les explications claires."],
                    ];
                @endphp

                @foreach($testimonials as $i => $t)
                <div class="fade-up opacity-0 p-8 bg-gradient-to-br from-[#FED9B7] to-[#fef9f8] shadow-xl rounded-2xl border border-[#FED9B7] hover:shadow-[0_0_25px_rgba(254,217,183,0.25)] transition-all duration-700 relative group" style="animation-delay: {{ $i * 0.1 }}s">
                    <i class="fas fa-quote-right absolute top-6 right-6 text-3xl text-[#14204d]/20 group-hover:text-white/40 transition-colors duration-300"></i>

                    <div class="flex items-center gap-4 mb-6">
                        <img src="{{ $t['img'] }}" alt="{{ $t['name'] }}" class="w-16 h-16 rounded-full object-cover border-2 border-[#14204d]/20 shadow-md" loading="lazy">
                        <div>
                            <h4 class="font-bold text-[#14204d]">{{ $t['name'] }}</h4>
                            <p class="text-sm text-[#14204d]/70">{{ $t['role'] }}</p>
                        </div>
                    </div>

                    <div class="flex gap-1 mb-4">
                        @for($s = 0; $s < 5; $s++)
                        <i class="fas fa-star {{ $s < $t['rating'] ? 'text-[#14204d]' : 'text-white/40' }}"></i>
                        @endfor
                    </div>

                    <p class="text-[#14204d] leading-relaxed italic">"{{ $t['text'] }}"</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ====================================================== --}}
    {{-- ACTUALITÉS / BLOG                                       --}}
    {{-- ====================================================== --}}
    <section class="relative py-24 bg-gradient-to-br from-[#fffdf8] via-[#fffaf2] to-[#fef9f8] overflow-hidden">
        <div class="absolute -top-10 left-10 w-72 h-72 bg-[#FED9B7] rounded-full blur-3xl opacity-30 animate-pulse-slow"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-[#fffaf2] rounded-full blur-3xl opacity-20 animate-pulse-slow"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center mb-16 fade-up opacity-0">
                <h2 class="text-4xl md:text-5xl font-bold text-[#14204d] mb-4">Actualités & Conseils</h2>
                <p class="text-lg md:text-xl text-[#14204d]/70 max-w-2xl mx-auto">Restez informé des dernières tendances du marché immobilier</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10 max-w-6xl mx-auto mb-12">
                @php
                    $articles = [
                        ['img'=>'https://images.pexels.com/photos/1181396/pexels-photo-1181396.jpeg?auto=compress&cs=tinysrgb&w=600','category'=>'Investissement','date'=>'15 Mars 2026','read'=>5,'title'=>'10 conseils pour réussir votre investissement locatif','excerpt'=>'Découvrez les meilleures stratégies pour maximiser votre rentabilité locative et éviter les pièges courants.'],
                        ['img'=>'https://images.pexels.com/photos/1370704/pexels-photo-1370704.jpeg?auto=compress&cs=tinysrgb&w=600','category'=>'Achat','date'=>'2 Avril 2026','read'=>8,'title'=>'Guide complet de l\'achat immobilier en 2026','excerpt'=>'Toutes les étapes à suivre pour acheter votre bien immobilier en toute sérénité cette année.'],
                        ['img'=>'https://images.pexels.com/photos/2119714/pexels-photo-2119714.jpeg?auto=compress&cs=tinysrgb&w=600','category'=>'Marché','date'=>'20 Mai 2026','read'=>6,'title'=>'Les quartiers en pleine évolution à Dakar','excerpt'=>'Identifiez les zones à fort potentiel pour votre prochain achat ou investissement immobilier.'],
                    ];
                @endphp

                @foreach($articles as $i => $a)
                <div class="fade-up opacity-0 bg-white/80 backdrop-blur-md rounded-3xl shadow-xl border border-[#FED9B7]/30 overflow-hidden hover:shadow-2xl hover:scale-[1.02] transition-all duration-500 flex flex-col min-h-[480px] group" style="animation-delay: {{ $i * 0.15 }}s">
                    <div class="relative h-60 overflow-hidden">
                        <img src="{{ $a['img'] }}" alt="{{ $a['title'] }}" class="w-full h-full object-cover transform transition-transform duration-700 group-hover:scale-110">
                        <span class="absolute top-4 left-4 bg-gradient-to-r from-[#FED9B7] to-[#fbbf77] text-[#14204d] px-4 py-1 rounded-full text-xs font-semibold shadow-md">{{ $a['category'] }}</span>
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <div class="flex items-center gap-4 text-sm text-[#14204d]/70 mb-3">
                            <div class="flex items-center gap-1"><i class="fas fa-calendar text-[#FED9B7]"></i><span>{{ $a['date'] }}</span></div>
                            <div class="flex items-center gap-1"><i class="fas fa-clock text-[#FED9B7]"></i><span>{{ $a['read'] }} min</span></div>
                        </div>
                        <h3 class="text-xl font-bold text-[#14204d] mb-3 group-hover:text-[#f7b79c] transition-colors">{{ $a['title'] }}</h3>
                        <p class="text-[#14204d]/70 mb-6 leading-relaxed flex-1">{{ $a['excerpt'] }}</p>
                        <span class="flex items-center gap-2 text-[#f7b79c] font-semibold group-hover:gap-3 transition-all duration-300 mt-auto cursor-pointer">
                            Lire l'article <i class="fas fa-arrow-right"></i>
                        </span>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center fade-up opacity-0">
                <a href="{{ route('login') }}" class="inline-block bg-gradient-to-r from-[#FED9B7] to-[#fbbf77] text-[#14204d] px-8 py-4 rounded-2xl font-bold shadow-lg hover:scale-105 transition-transform">
                    Voir tous les articles
                </a>
            </div>
        </div>
    </section>

    {{-- ====================================================== --}}
    {{-- CTA FINAL                                               --}}
    {{-- ====================================================== --}}
    <section class="py-20 relative overflow-hidden" style="background: linear-gradient(135deg, #14204d 0%, #1e3a8a 50%, #0f172a 100%);">
        <div class="absolute top-10 left-10 w-96 h-96 bg-[#FED9B7] rounded-full blur-3xl opacity-10 animate-pulse-slow"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-[#f7b79c] rounded-full blur-3xl opacity-10 animate-pulse-slow"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6 fade-up opacity-0">Prêt à concrétiser votre projet immobilier ?</h2>
                <p class="text-xl text-white/70 mb-12 fade-up opacity-0">Notre équipe d'experts est à votre disposition pour vous accompagner à chaque étape</p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach([
                        ['fa-calculator','Estimation gratuite','Évaluez votre bien en quelques clics','Estimer mon bien'],
                        ['fa-phone','Appelez-nous','Un conseiller à votre écoute','+221 77 000 00 00'],
                        ['fa-envelope','Contactez-nous','Une question ? Écrivez-nous','Envoyer un message'],
                    ] as $i => $c)
                    <div class="fade-up opacity-0 bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20 hover:bg-white/15 transition-all duration-500 flex flex-col items-center text-center min-h-[320px]" style="animation-delay: {{ $i * 0.15 }}s">
                        <div class="w-16 h-16 mb-4 rounded-full bg-gradient-to-br from-[#FED9B7] to-[#f7b79c] flex items-center justify-center shadow-lg transition-transform duration-500 hover:scale-110">
                            <i class="fas {{ $c[0] }} text-2xl text-[#14204d]"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">{{ $c[1] }}</h3>
                        <p class="text-white/70 mb-6 flex-1">{{ $c[2] }}</p>
                        <a href="{{ route('login') }}" class="w-full bg-gradient-to-r from-[#FED9B7] to-[#f7b79c] text-[#14204d] py-3 px-4 rounded-xl font-bold hover:scale-105 transition-transform">
                            {{ $c[3] }}
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    @include('components.footer')

    {{-- ====================================================== --}}
    {{-- STYLES & ANIMATIONS                                     --}}
    {{-- ====================================================== --}}
    <style>
        .twinkle { animation: twinkle 3s ease-in-out infinite; }
        @keyframes twinkle {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.5); }
        }

        .animate-pulse-slow { animation: pulseSlow 6s ease-in-out infinite; }
        @keyframes pulseSlow {
            0%, 100% { opacity: 0.6; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.08); }
        }

        .text-shimmer {
            background-size: 200% auto;
            animation: shimmer 5s linear infinite;
        }
        @keyframes shimmer {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .fade-up { transform: translateY(40px); transition: opacity 0.8s ease, transform 0.8s ease; }
        .fade-up.visible { opacity: 1 !important; transform: translateY(0); }
    </style>

   <script>
    document.addEventListener('DOMContentLoaded', function () {

        // ===== Animation au scroll =====
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('visible');
            });
        }, { threshold: 0.15 });
        document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

        // ===== Carrousel Hero (slides en fondu) =====
        const slides = document.querySelectorAll('.hero-slide');
        const dots   = document.querySelectorAll('.hero-dot');
        let current  = 0;

        if (slides.length > 1) {
            setInterval(() => {
                slides[current].classList.remove('opacity-100');
                slides[current].classList.add('opacity-0');
                dots[current].classList.remove('bg-[#FED9B7]', 'w-8');
                dots[current].classList.add('bg-white/40');

                current = (current + 1) % slides.length;

                slides[current].classList.remove('opacity-0');
                slides[current].classList.add('opacity-100');
                dots[current].classList.remove('bg-white/40');
                dots[current].classList.add('bg-[#FED9B7]', 'w-8');
            }, 4000); // change toutes les 4 secondes
        }

        // ===== Toggle Acheter / Louer =====
        document.querySelectorAll('.search-tab').forEach(tab => {
            tab.addEventListener('click', function () {
                document.querySelectorAll('.search-tab').forEach(t => {
                    t.classList.remove('text-[#14204d]', 'bg-gradient-to-r', 'from-[#FED9B7]', 'to-[#f7b79c]');
                    t.classList.add('text-white/70', 'bg-white/5');
                });
                this.classList.remove('text-white/70', 'bg-white/5');
                this.classList.add('text-[#14204d]', 'bg-gradient-to-r', 'from-[#FED9B7]', 'to-[#f7b79c]');
            });
        });

        // ===== Favoris =====
        document.querySelectorAll('.favorite-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const icon = this.querySelector('i');
                if (icon.classList.contains('far')) {
                    icon.classList.replace('far','fas');
                    icon.classList.replace('text-gray-600','text-red-500');
                } else {
                    icon.classList.replace('fas','far');
                    icon.classList.replace('text-red-500','text-gray-600');
                }
            });
        });
    });
</script>

</body>
</html>