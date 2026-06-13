@extends('layouts.app')
@section('title','Biens disponibles')
@section('page-title','Biens disponibles')

@section('content')

{{-- ===== FILTRES ===== --}}
<form method="GET" id="form-filtres" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6 space-y-4">
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div>
            <label class="block text-xs text-slate-400 mb-1">Type</label>
            <select name="type" class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm outline-none">
                <option value="">Tous</option>
                @foreach(['Appartement','Villa','Bureau','Terrain','Commerce'] as $t)
                <option value="{{ $t }}" {{ request('type')==$t?'selected':'' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1">Transaction</label>
            <select name="transaction" class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm outline-none">
                <option value="">Toutes</option>
                <option value="Vente" {{ request('transaction')=='Vente'?'selected':'' }}>Vente</option>
                <option value="Location" {{ request('transaction')=='Location'?'selected':'' }}>Location</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1">Quartier</label>
            <select name="quartier" class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm outline-none">
                <option value="">Tous</option>
                @foreach($quartiers as $q)
                <option value="{{ $q }}" {{ request('quartier')==$q?'selected':'' }}>{{ $q }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1">Prix max (FCFA)</label>
            <input type="number" name="prix_max" value="{{ request('prix_max') }}" placeholder="Ex: 50 000 000"
                   class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm outline-none">
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full bg-[#2d1a4a] text-white rounded-xl py-2 text-sm font-medium hover:opacity-90 transition">
                <i class="fas fa-search mr-1"></i> Filtrer
            </button>
        </div>
    </div>

    {{-- ===== FILTRE GÉOGRAPHIQUE ===== --}}
    <div class="border-t border-gray-100 pt-4">
        <div class="flex items-center justify-between mb-3">
            <label class="text-xs font-semibold text-slate-600 uppercase tracking-wide">
                <i class="fas fa-map-marker-alt mr-1 text-[#2d1a4a]"></i> Recherche autour de moi
            </label>
            @if(request('lat'))
            <a href="{{ route('client.biens.index') }}" class="text-xs text-red-400 hover:text-red-600">
                <i class="fas fa-times mr-1"></i>Réinitialiser la localisation
            </a>
            @endif
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-xs text-slate-400 mb-1">Rayon (km)</label>
                <input type="number" name="distance" id="input-distance" value="{{ request('distance', 5) }}" min="1" max="100"
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm outline-none">
            </div>
            <input type="hidden" name="lat" id="input-lat" value="{{ request('lat') }}">
            <input type="hidden" name="lng" id="input-lng" value="{{ request('lng') }}">
            <div class="md:col-span-2 flex gap-2">
                <button type="button" id="btn-geoloc"
                        class="flex-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-xl py-2 text-sm font-medium hover:bg-emerald-100 transition">
                    <i class="fas fa-location-arrow mr-1"></i> Utiliser ma position
                </button>
                <button type="button" id="btn-choisir-carte"
                        class="flex-1 bg-blue-50 text-blue-700 border border-blue-200 rounded-xl py-2 text-sm font-medium hover:bg-blue-100 transition">
                    <i class="fas fa-map mr-1"></i> Choisir sur la carte
                </button>
            </div>
        </div>
        @if(request('lat'))
        <p class="text-xs text-slate-400 mt-2">
            <i class="fas fa-check-circle text-emerald-500"></i>
            Position définie — affichage des biens dans un rayon de {{ request('distance', 5) }} km
        </p>
        @endif
    </div>
</form>

{{-- ===== CARTE INTERACTIVE ===== --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-6">
    <div id="carte-biens" style="height: 380px; border-radius: 12px;"></div>
    <p class="text-xs text-slate-400 mt-2 text-center" id="hint-carte">
        <i class="fas fa-info-circle"></i> Cliquez sur "Choisir sur la carte" puis cliquez sur la carte pour définir votre position de recherche.
    </p>
</div>

{{-- ===== LISTE DES BIENS ===== --}}
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($biens as $bien)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
        @if($bien->getFirstMediaUrl('photos'))
        <img src="{{ $bien->getFirstMediaUrl('photos','thumb') }}" class="w-full h-44 object-cover">
        @else
        <div class="w-full h-44 bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center">
            <i class="fas fa-building text-slate-300 text-4xl"></i>
        </div>
        @endif
        <div class="p-4">
            <div class="flex items-start justify-between mb-2">
                <div>
                    <p class="font-semibold text-slate-800 text-sm">{{ $bien->adresse }}</p>
                    <p class="text-xs text-slate-400">{{ $bien->quartier }} • {{ $bien->type }}</p>
                    @if(isset($bien->distance))
                    <p class="text-xs text-emerald-600 mt-1">
                        <i class="fas fa-route"></i> {{ number_format($bien->distance, 1) }} km de votre position
                    </p>
                    @endif
                </div>
                <span class="text-xs px-2 py-1 rounded-full bg-blue-100 text-blue-600">{{ $bien->transaction }}</span>
            </div>
            <div class="flex items-center justify-between mt-3">
                <p class="text-lg font-bold text-[#2d1a4a]">{{ number_format($bien->prix,0,',',' ') }} FCFA</p>
                <span class="text-xs text-slate-400">{{ $bien->surface }} m²</span>
            </div>
            <a href="{{ route('client.biens.show', $bien) }}"
               class="mt-3 block text-center bg-[#2d1a4a] text-white py-2 rounded-xl text-sm font-medium hover:opacity-90 transition">
                Voir le détail
            </a>
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-16 text-slate-400">
        <i class="fas fa-search text-5xl mb-4"></i>
        <p>Aucun bien ne correspond à vos critères</p>
    </div>
    @endforelse
</div>

{{-- ===== Données pour la carte (calculées en PHP, hors de @json multi-lignes) ===== --}}
@php
    $biensMapData = $biens->map(function($b) {
        return [
            'lat'     => $b->latitude,
            'lng'     => $b->longitude,
            'adresse' => $b->adresse,
            'type'    => $b->type,
            'prix'    => number_format($b->prix, 0, ',', ' '),
            'url'     => route('client.biens.show', $b),
        ];
    });
@endphp

{{-- ===== LEAFLET (OpenStreetMap — gratuit, sans clé API) ===== --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Centre par défaut : Dakar
    const centreDefaut = [14.7167, -17.4677];
    const lat = {{ request('lat', 'null') }};
    const lng = {{ request('lng', 'null') }};

    const carte = L.map('carte-biens').setView(
        lat && lng ? [lat, lng] : centreDefaut,
        lat && lng ? 12 : 11
    );

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19,
    }).addTo(carte);

    // ——— Marqueurs des biens ———
    const biens = @json($biensMapData);

    const iconBien = L.icon({
        iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
        shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
    });

    biens.forEach(b => {
        if (!b.lat || !b.lng) return;
        L.marker([b.lat, b.lng], { icon: iconBien })
            .addTo(carte)
            .bindPopup(`
                <strong>📍 ${b.adresse}</strong><br>
                ${b.type} — ${b.prix} FCFA<br>
                <a href="${b.url}" class="text-[#2d1a4a] underline">Voir le détail</a>
            `);
    });

    // ——— Marqueur de la position de recherche (si définie) ———
    let marqueurPosition = null;
    if (lat && lng) {
        marqueurPosition = L.circleMarker([lat, lng], {
            radius: 8, color: '#2d1a4a', fillColor: '#2d1a4a', fillOpacity: 0.6
        }).addTo(carte).bindPopup('📍 Votre position de recherche');

        // Cercle du rayon
        const distanceKm = {{ request('distance', 5) }};
        L.circle([lat, lng], {
            radius: distanceKm * 1000, // mètres
            color: '#2d1a4a', fillColor: '#2d1a4a', fillOpacity: 0.08, weight: 1
        }).addTo(carte);
    }

    // ——— Bouton "Utiliser ma position" (géolocalisation navigateur) ———
    document.getElementById('btn-geoloc').addEventListener('click', function () {
        if (!navigator.geolocation) {
            alert('La géolocalisation n\'est pas supportée par votre navigateur.');
            return;
        }
        const btn = this;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Localisation...';

        navigator.geolocation.getCurrentPosition(
            function (pos) {
                document.getElementById('input-lat').value = pos.coords.latitude;
                document.getElementById('input-lng').value = pos.coords.longitude;
                document.getElementById('form-filtres').submit();
            },
            function () {
                alert('Impossible d\'obtenir votre position. Vérifiez les autorisations de localisation.');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-location-arrow mr-1"></i> Utiliser ma position';
            }
        );
    });

    // ——— Bouton "Choisir sur la carte" ———
    let modeChoixCarte = false;
    document.getElementById('btn-choisir-carte').addEventListener('click', function () {
        modeChoixCarte = !modeChoixCarte;
        const hint = document.getElementById('hint-carte');
        if (modeChoixCarte) {
            this.classList.add('ring-2', 'ring-blue-400');
            hint.innerHTML = '<i class="fas fa-hand-pointer text-blue-500"></i> Cliquez sur la carte pour définir votre position de recherche...';
            carte.getContainer().style.cursor = 'crosshair';
        } else {
            this.classList.remove('ring-2', 'ring-blue-400');
            hint.innerHTML = '<i class="fas fa-info-circle"></i> Cliquez sur "Choisir sur la carte" puis cliquez sur la carte pour définir votre position de recherche.';
            carte.getContainer().style.cursor = '';
        }
    });

    carte.on('click', function (e) {
        if (!modeChoixCarte) return;

        document.getElementById('input-lat').value = e.latlng.lat;
        document.getElementById('input-lng').value = e.latlng.lng;
        document.getElementById('form-filtres').submit();
    });
});
</script>

@endsection