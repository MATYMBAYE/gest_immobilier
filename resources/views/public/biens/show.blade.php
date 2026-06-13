<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $bien->type }} - {{ $bien->quartier }} | SenHabita</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">

    @include('components.header')

    <div class="pt-28 pb-16 max-w-5xl mx-auto px-6 space-y-6">

        {{-- Fil d'ariane --}}
        <div class="text-sm text-slate-400">
            <a href="{{ route('home') }}" class="hover:text-[#14204d]">Accueil</a>
            <span class="mx-2">/</span>
            <span class="text-slate-600">{{ $bien->type }} — {{ $bien->quartier }}</span>
        </div>

        {{-- ===== GALERIE PHOTOS ===== --}}
        @php $photos = $bien->getMedia('photos'); @endphp

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            @if($photos->count())
                <div class="relative">
                    <img id="photo-principale" src="{{ $photos->first()->getUrl() }}"
                         class="w-full h-96 object-cover" alt="{{ $bien->adresse }}">

                    <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs font-semibold
                        {{ $bien->statut=='Disponible'?'bg-emerald-500 text-white':'bg-slate-700 text-white' }}">
                        {{ $bien->statut }}
                    </span>

                    @if($photos->count() > 1)
                    <span class="absolute bottom-4 right-4 bg-black/50 text-white text-xs px-3 py-1 rounded-full">
                        <i class="fas fa-images mr-1"></i> <span id="photo-compteur">1</span> / {{ $photos->count() }}
                    </span>
                    @endif
                </div>

                @if($photos->count() > 1)
                <div class="flex gap-2 p-3 overflow-x-auto bg-slate-50">
                    @foreach($photos as $i => $photo)
                    <img src="{{ $photo->getUrl('thumb') }}"
                         data-full="{{ $photo->getUrl() }}"
                         data-index="{{ $i + 1 }}"
                         class="thumb-photo w-20 h-20 object-cover rounded-lg cursor-pointer border-2 flex-shrink-0 transition
                                {{ $i === 0 ? 'border-[#14204d]' : 'border-transparent hover:border-slate-300' }}">
                    @endforeach
                </div>
                @endif
            @else
                <div class="w-full h-96 bg-slate-100 flex flex-col items-center justify-center text-slate-300">
                    <i class="fas fa-image text-6xl mb-3"></i>
                    <p class="text-sm">Aucune photo disponible</p>
                </div>
            @endif
        </div>

        {{-- ===== INFOS PRINCIPALES + CTA ===== --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-start justify-between mb-2">
                    <div>
                        <h1 class="text-2xl font-bold text-[#14204d]">{{ $bien->adresse }}</h1>
                        <p class="text-slate-400 text-sm mt-1"><i class="fas fa-location-dot mr-1"></i>{{ $bien->quartier }} — {{ $bien->type }}</p>
                    </div>
                    <span class="text-xs px-3 py-1 rounded-full bg-blue-100 text-blue-600 font-medium">{{ $bien->transaction }}</span>
                </div>

                <p class="text-3xl font-bold text-[#14204d] my-4">
                    {{ number_format($bien->prix,0,',',' ') }} FCFA
                    @if($bien->transaction === 'Location')<span class="text-base text-slate-400">/mois</span>@endif
                </p>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 my-6">
                    <div class="bg-slate-50 rounded-xl p-4 text-center">
                        <i class="fas fa-home text-[#f7b79c] mb-1 text-lg"></i>
                        <p class="text-sm font-semibold text-slate-800">{{ $bien->type }}</p>
                        <p class="text-xs text-slate-400">Type</p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4 text-center">
                        <i class="fas fa-expand text-[#f7b79c] mb-1 text-lg"></i>
                        <p class="text-sm font-semibold text-slate-800">{{ $bien->surface }} m²</p>
                        <p class="text-xs text-slate-400">Surface</p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4 text-center">
                        <i class="fas fa-tag text-[#f7b79c] mb-1 text-lg"></i>
                        <p class="text-sm font-semibold text-slate-800">{{ $bien->transaction }}</p>
                        <p class="text-xs text-slate-400">Transaction</p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4 text-center">
                        <i class="fas fa-circle-check text-[#f7b79c] mb-1 text-lg"></i>
                        <p class="text-sm font-semibold text-slate-800">{{ $bien->statut }}</p>
                        <p class="text-xs text-slate-400">Statut</p>
                    </div>
                </div>

                <h2 class="text-sm font-semibold text-slate-700 mb-2">Adresse complète</h2>
                <p class="text-sm text-slate-500">{{ $bien->adresse }}, {{ $bien->quartier }}</p>
            </div>

            {{-- CTA Connexion --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="w-14 h-14 bg-[#14204d]/10 rounded-2xl flex items-center justify-center mb-4">
                    <i class="fas fa-calendar-check text-[#14204d] text-2xl"></i>
                </div>
                <h2 class="font-bold text-[#14204d] mb-2">Ce bien vous intéresse ?</h2>
                <p class="text-sm text-slate-500 mb-5">Connectez-vous ou créez un compte pour planifier une visite et échanger avec l'agence.</p>

                <a href="{{ route('login') }}"
                   class="block text-center bg-gradient-to-r from-[#FED9B7] to-[#f7b79c] text-[#14204d] py-3 rounded-xl text-sm font-bold hover:opacity-90 transition mb-3">
                    <i class="fas fa-calendar-plus mr-2"></i> Planifier une visite
                </a>
                <a href="{{ route('home') }}"
                   class="block text-center border border-gray-200 text-slate-600 py-3 rounded-xl text-sm font-semibold hover:bg-gray-50 transition">
                    ← Retour à l'accueil
                </a>

                @if($bien->agent)
                <div class="mt-6 pt-6 border-t border-gray-100">
                    <p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Agent en charge</p>
                    <p class="text-sm font-semibold text-slate-700">{{ $bien->agent->name }}</p>
                </div>
                @endif
            </div>
        </div>

        {{-- ===== BIENS SIMILAIRES ===== --}}
        @if($similaires->isNotEmpty())
        <div>
            <h2 class="text-xl font-bold text-[#14204d] mb-4">Biens similaires</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($similaires as $s)
                <a href="{{ route('biens.public.show', $s) }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition block">
                    @if($s->getFirstMediaUrl('photos'))
                    <img src="{{ $s->getFirstMediaUrl('photos','thumb') }}" class="w-full h-36 object-cover">
                    @else
                    <div class="w-full h-36 bg-slate-100 flex items-center justify-center">
                        <i class="fas fa-building text-slate-300 text-3xl"></i>
                    </div>
                    @endif
                    <div class="p-4">
                        <p class="font-semibold text-slate-800 text-sm">{{ $s->adresse }}</p>
                        <p class="text-xs text-slate-400 mb-2">{{ $s->quartier }}</p>
                        <p class="font-bold text-[#14204d]">{{ number_format($s->prix,0,',',' ') }} FCFA</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

    </div>

    @include('components.footer')

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const main    = document.getElementById('photo-principale');
        const counter = document.getElementById('photo-compteur');

        document.querySelectorAll('.thumb-photo').forEach(thumb => {
            thumb.addEventListener('click', function () {
                if (!main) return;
                main.src = this.dataset.full;
                if (counter) counter.textContent = this.dataset.index;

                document.querySelectorAll('.thumb-photo').forEach(t => {
                    t.classList.remove('border-[#14204d]');
                    t.classList.add('border-transparent');
                });
                this.classList.remove('border-transparent');
                this.classList.add('border-[#14204d]');
            });
        });
    });
    </script>

</body>
</html>