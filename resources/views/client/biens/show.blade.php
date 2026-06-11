
@extends('layouts.app')
@section('title','Détail du bien')
@section('page-title','Détail du bien')

@section('content')
<div class="max-w-2xl space-y-5">
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    @if($bien->getFirstMediaUrl('photos'))
    <img src="{{ $bien->getFirstMediaUrl('photos') }}" class="w-full h-64 object-cover">
    @else
    <div class="w-full h-48 bg-slate-100 flex items-center justify-center">
        <i class="fas fa-building text-slate-300 text-6xl"></i>
    </div>
    @endif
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
        </dl>
        <a href="{{ route('client.biens.index') }}" class="border border-gray-200 text-slate-600 px-4 py-2 rounded-xl text-sm hover:bg-gray-50 transition">← Retour</a>
    </div>
</div>
</div>
@endsection
