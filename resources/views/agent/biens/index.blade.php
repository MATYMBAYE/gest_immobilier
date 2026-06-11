
@extends('layouts.app')
@section('title','Mes Biens')
@section('page-title','Mes Biens')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-lg font-semibold text-slate-700">{{ count($biens) }} bien(s)</h2>
    <a href="{{ route('agent.biens.create') }}" class="bg-[#1a3a2a] text-white px-4 py-2 rounded-xl text-sm font-medium hover:opacity-90 transition flex items-center gap-2">
        <i class="fas fa-plus"></i> Nouveau bien
    </a>
</div>
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($biens as $bien)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
        @if($bien->getFirstMediaUrl('photos'))
        <img src="{{ $bien->getFirstMediaUrl('photos','thumb') }}" class="w-full h-40 object-cover">
        @else
        <div class="w-full h-40 bg-slate-100 flex items-center justify-center">
            <i class="fas fa-building text-slate-300 text-4xl"></i>
        </div>
        @endif
        <div class="p-4">
            <div class="flex items-start justify-between mb-2">
                <div>
                    <p class="font-semibold text-slate-800 text-sm">{{ $bien->adresse }}</p>
                    <p class="text-xs text-slate-400">{{ $bien->quartier }} • {{ $bien->type }}</p>
                </div>
                <span class="text-xs px-2 py-1 rounded-full {{ $bien->statut==='Disponible'?'bg-emerald-100 text-emerald-600':'bg-gray-100 text-gray-500' }}">{{ $bien->statut }}</span>
            </div>
            <p class="text-lg font-bold text-[#14204d] mb-3">{{ number_format($bien->prix,0,',',' ') }} FCFA</p>
            <div class="flex gap-2">
                <a href="{{ route('agent.biens.show', $bien) }}" class="flex-1 text-center border border-gray-200 text-slate-600 py-1.5 rounded-lg text-xs hover:bg-gray-50 transition">Voir</a>
                <a href="{{ route('agent.biens.edit', $bien) }}" class="flex-1 text-center bg-amber-50 text-amber-600 py-1.5 rounded-lg text-xs hover:bg-amber-100 transition">Modifier</a>
                <form method="POST" action="{{ route('agent.biens.destroy', $bien) }}" onsubmit="return confirm('Supprimer ?')">
                    @csrf @method('DELETE')
                    <button class="px-3 py-1.5 bg-red-50 text-red-500 rounded-lg text-xs hover:bg-red-100 transition"><i class="fas fa-trash"></i></button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-16 text-slate-400">
        <i class="fas fa-building text-5xl mb-4"></i>
        <p>Aucun bien pour le moment</p>
        <a href="{{ route('agent.biens.create') }}" class="mt-4 inline-block text-sm text-emerald-600 hover:underline">Ajouter votre premier bien →</a>
    </div>
    @endforelse
</div>
@endsection
