@extends('layouts.app')
@section('title','Détails du Bien')
@section('page-title','Détails du Bien')
@section('page-subtitle','Informations complètes')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                {{ $bien->statut=='Disponible'?'bg-emerald-100 text-emerald-700':
                  ($bien->statut=='Réservé'?'bg-amber-100 text-amber-700':
                  ($bien->statut=='Vendu'||$bien->statut=='Loué'?'bg-blue-100 text-blue-700':'bg-slate-100 text-slate-600')) }}">
                {{ $bien->statut }}
            </span>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('biens.edit', $bien) }}" class="bg-[#14204d] text-white px-4 py-2 rounded-xl text-sm font-semibold hover:opacity-90 flex items-center gap-2">
                <i class="fas fa-edit"></i> Modifier
            </a>
            <a href="{{ route('biens.index') }}" class="border border-slate-300 text-slate-700 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-slate-50">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-5">
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                <h2 class="text-base font-semibold text-slate-800 mb-4">Caractéristiques</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-slate-50 rounded-xl p-4">
                        <p class="text-xs text-slate-500 uppercase tracking-wide">Type</p>
                        <p class="text-sm font-semibold text-slate-800 mt-1">{{ $bien->type }}</p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4">
                        <p class="text-xs text-slate-500 uppercase tracking-wide">Transaction</p>
                        <p class="text-sm font-semibold text-slate-800 mt-1">{{ $bien->transaction }}</p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4">
                        <p class="text-xs text-slate-500 uppercase tracking-wide">Surface</p>
                        <p class="text-sm font-semibold text-slate-800 mt-1">{{ $bien->surface }} m²</p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4">
                        <p class="text-xs text-slate-500 uppercase tracking-wide">Prix</p>
                        <p class="text-sm font-semibold text-slate-800 mt-1">{{ number_format($bien->prix,0,',',' ') }} FCFA</p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4">
                        <p class="text-xs text-slate-500 uppercase tracking-wide">Quartier</p>
                        <p class="text-sm font-semibold text-slate-800 mt-1">{{ $bien->quartier }}</p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4">
                        <p class="text-xs text-slate-500 uppercase tracking-wide">Agent responsable</p>
                        <p class="text-sm font-semibold text-slate-800 mt-1">{{ $bien->agent->name ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="mt-4 bg-slate-50 rounded-xl p-4">
                    <p class="text-xs text-slate-500 uppercase tracking-wide">Adresse complète</p>
                    <p class="text-sm font-semibold text-slate-800 mt-1">{{ $bien->adresse }}</p>
                </div>
                @if($bien->latitude && $bien->longitude)
                <div class="mt-4 bg-slate-50 rounded-xl p-4">
                    <p class="text-xs text-slate-500 uppercase tracking-wide">Coordonnées GPS</p>
                    <p class="text-sm font-semibold text-slate-800 mt-1">{{ $bien->latitude }}, {{ $bien->longitude }}</p>
                </div>
                @endif
            </div>
        </div>
        <div class="space-y-5">
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                <h2 class="text-base font-semibold text-slate-800 mb-4">Photos</h2>
                @php $photos = $bien->getMedia('photos'); @endphp
                @forelse($photos as $photo)
                    <img src="{{ $photo->getUrl() }}" alt="Photo" class="w-full rounded-xl mb-3 object-cover max-h-48">
                @empty
                    <div class="text-center py-8 text-slate-400">
                        <i class="fas fa-image text-3xl mb-2"></i>
                        <p class="text-sm">Aucune photo</p>
                    </div>
                @endforelse
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                <h2 class="text-base font-semibold text-slate-800 mb-3">Actions</h2>
                <form method="POST" action="{{ route('biens.destroy', $bien) }}" onsubmit="return confirm('Supprimer ce bien ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full bg-red-50 text-red-600 border border-red-200 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-red-100 transition">
                        <i class="fas fa-trash mr-1"></i> Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
