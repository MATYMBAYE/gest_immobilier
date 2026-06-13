@extends('layouts.app')
@section('title','Détails du Bien')
@section('page-title','Détails du Bien')
@section('page-subtitle','Informations complètes')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex justify-between items-center">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
            {{ $bien->statut=='Disponible'?'bg-emerald-100 text-emerald-700':
              ($bien->statut=='Réservé'?'bg-amber-100 text-amber-700':'bg-blue-100 text-blue-700') }}">
            {{ $bien->statut }}
        </span>
        <div class="flex gap-3">
            <a href="{{ route('agent.biens.disponibilites.index', $bien) }}" class="bg-emerald-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:opacity-90 flex items-center gap-2">
                <i class="fas fa-clock"></i> Créneaux
            </a>
            <a href="{{ route('agent.biens.edit', $bien) }}" class="bg-[#1a3a2a] text-white px-4 py-2 rounded-xl text-sm font-semibold hover:opacity-90 flex items-center gap-2">
                <i class="fas fa-edit"></i> Modifier
            </a>
            <a href="{{ route('agent.biens.index') }}" class="border border-slate-300 text-slate-700 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-slate-50">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-5">

            {{-- ===== GALERIE PHOTOS ===== --}}
            @php $photos = $bien->getMedia('photos'); @endphp
            <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm">
                @if($photos->count())
                    <div class="relative">
                        <img id="photo-principale" src="{{ $photos->first()->getUrl() }}"
                             class="w-full h-80 object-cover" alt="{{ $bien->adresse }}">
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
                                    {{ $i === 0 ? 'border-[#1a3a2a]' : 'border-transparent hover:border-slate-300' }}">
                        @endforeach
                    </div>
                    @endif
                @else
                    <div class="w-full h-64 flex items-center justify-center text-slate-300">
                        <i class="fas fa-image text-5xl"></i>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                <h2 class="text-base font-semibold text-slate-800 mb-4">Caractéristiques</h2>
                <div class="grid grid-cols-2 gap-4">
                    @foreach([['Type',$bien->type],['Transaction',$bien->transaction],['Surface',$bien->surface.' m²'],['Prix',number_format($bien->prix,0,',',' ').' FCFA'],['Quartier',$bien->quartier],['Adresse',$bien->adresse]] as $info)
                    <div class="bg-slate-50 rounded-xl p-4">
                        <p class="text-xs text-slate-500 uppercase tracking-wide">{{ $info[0] }}</p>
                        <p class="text-sm font-semibold text-slate-800 mt-1">{{ $info[1] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div>
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                <h2 class="text-base font-semibold text-slate-800 mb-4">Photos ({{ $photos->count() }})</h2>
                @forelse($photos as $photo)
                    <img src="{{ $photo->getUrl('thumb') }}" class="w-full rounded-xl mb-3 object-cover h-32 cursor-pointer thumb-photo"
                         data-full="{{ $photo->getUrl() }}" data-index="0">
                @empty
                    <div class="text-center py-8 text-slate-400"><i class="fas fa-image text-3xl mb-2 block"></i>Aucune photo</div>
                @endforelse
            </div>
        </div>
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
            if (counter && this.dataset.index !== '0') counter.textContent = this.dataset.index;

            document.querySelectorAll('.thumb-photo').forEach(t => {
                t.classList.remove('border-[#1a3a2a]');
                t.classList.add('border-transparent');
            });
            this.classList.remove('border-transparent');
            this.classList.add('border-[#1a3a2a]');
        });
    });
});
</script>
@endsection