@extends('layouts.app')
@section('title','Détail du bien')
@section('page-title','Détail du bien')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">

    {{-- ===== GALERIE PHOTOS ===== --}}
    @php $photos = $bien->getMedia('photos'); @endphp

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @if($photos->count())
            {{-- Image principale --}}
            <div class="relative">
                <img id="photo-principale" src="{{ $photos->first()->getUrl() }}"
                     class="w-full h-72 object-cover" alt="{{ $bien->adresse }}">

                @if($photos->count() > 1)
                <span class="absolute bottom-4 right-4 bg-black/50 text-white text-xs px-3 py-1 rounded-full">
                    <i class="fas fa-images mr-1"></i> <span id="photo-compteur">1</span> / {{ $photos->count() }}
                </span>
                @endif
            </div>

            {{-- Miniatures --}}
            @if($photos->count() > 1)
            <div class="flex gap-2 p-3 overflow-x-auto bg-slate-50">
                @foreach($photos as $i => $photo)
                <img src="{{ $photo->getUrl('thumb') }}"
                     data-full="{{ $photo->getUrl() }}"
                     data-index="{{ $i + 1 }}"
                     class="thumb-photo w-20 h-20 object-cover rounded-lg cursor-pointer border-2 flex-shrink-0 transition
                            {{ $i === 0 ? 'border-[#2d1a4a]' : 'border-transparent hover:border-slate-300' }}">
                @endforeach
            </div>
            @endif
        @else
            <div class="w-full h-48 bg-slate-100 flex items-center justify-center">
                <i class="fas fa-building text-slate-300 text-6xl"></i>
            </div>
        @endif
    </div>

    {{-- ===== INFOS DU BIEN ===== --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h2 class="text-xl font-bold text-slate-800">{{ $bien->adresse }}</h2>
                    <p class="text-slate-400 text-sm">{{ $bien->quartier }} • {{ $bien->type }}</p>
                </div>
                <span class="text-sm px-3 py-1 rounded-full bg-blue-100 text-blue-600">{{ $bien->transaction }}</span>
            </div>

            <p class="text-2xl font-bold text-[#2d1a4a] mb-4">{{ number_format($bien->prix,0,',',' ') }} FCFA</p>

            <dl class="grid grid-cols-2 gap-3 text-sm mb-5">
                <div><dt class="text-slate-400">Surface</dt><dd class="font-medium">{{ $bien->surface }} m²</dd></div>
                <div><dt class="text-slate-400">Statut</dt><dd class="font-medium">{{ $bien->statut }}</dd></div>
                <div><dt class="text-slate-400">Photos</dt><dd class="font-medium">{{ $photos->count() }}</dd></div>
                @if($bien->agent)
                <div><dt class="text-slate-400">Agent</dt><dd class="font-medium">{{ $bien->agent->name }}</dd></div>
                @endif
            </dl>

            <div class="flex gap-3">
                <a href="{{ route('client.biens.index') }}" class="border border-gray-200 text-slate-600 px-4 py-2 rounded-xl text-sm hover:bg-gray-50 transition">
                    ← Retour
                </a>
                <a href="{{ route('client.visites.index') }}" class="bg-[#2d1a4a] text-white px-4 py-2 rounded-xl text-sm font-semibold hover:opacity-90 transition">
                    <i class="fas fa-calendar-plus mr-1"></i> Planifier une visite
                </a>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <h2 class="font-semibold text-slate-800 mb-2">Une question sur ce bien ?</h2>
    <p class="text-sm text-slate-500 mb-4">Envoyez un message à l'agent en charge — il pourra vous répondre et, si vous validez le bien, vous transmettre le contrat.</p>
    <form method="POST" action="{{ route('client.demandes.store', $bien) }}" class="space-y-3">
        @csrf
        <textarea name="message" rows="3" required placeholder="Ex : Bonjour, ce bien est-il toujours disponible ? Pourrions-nous organiser une visite ?"
                  class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#2d1a4a]"></textarea>
        <button class="bg-[#2d1a4a] text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:opacity-90 transition flex items-center gap-2">
            <i class="fas fa-paper-plane"></i> Envoyer ma demande
        </button>
    </form>
</div>
</div>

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
                t.classList.remove('border-[#2d1a4a]');
                t.classList.add('border-transparent');
            });
            this.classList.remove('border-transparent');
            this.classList.add('border-[#2d1a4a]');
        });
    });
});
</script>
@endsection