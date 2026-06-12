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
            <a href="{{ route('agent.biens.disponibilites.index', $bien) }}"
   class="bg-emerald-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:opacity-90 flex items-center gap-2">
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
        <div class="lg:col-span-2">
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
                <h2 class="text-base font-semibold text-slate-800 mb-4">Photos</h2>
                @forelse($bien->getMedia('photos') as $photo)
                    <img src="{{ $photo->getUrl() }}" class="w-full rounded-xl mb-3 object-cover max-h-48">
                @empty
                    <div class="text-center py-8 text-slate-400"><i class="fas fa-image text-3xl mb-2 block"></i>Aucune photo</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
