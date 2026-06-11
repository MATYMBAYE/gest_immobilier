
@extends('layouts.app')
@section('title','Biens disponibles')
@section('page-title','Biens disponibles')

@section('content')
{{-- Filtres --}}
<form method="GET" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6 grid grid-cols-2 md:grid-cols-4 gap-4">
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
        <label class="block text-xs text-slate-400 mb-1">Prix max (FCFA)</label>
        <input type="number" name="prix_max" value="{{ request('prix_max') }}" placeholder="Ex: 50 000 000"
               class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm outline-none">
    </div>
    <div class="flex items-end">
        <button type="submit" class="w-full bg-[#2d1a4a] text-white rounded-xl py-2 text-sm font-medium hover:opacity-90 transition">
            <i class="fas fa-search mr-1"></i> Filtrer
        </button>
    </div>
</form>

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
@endsection
