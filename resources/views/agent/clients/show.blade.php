
@extends('layouts.app')
@section('title','Fiche client')
@section('page-title','Fiche client')

@section('content')
<div class="max-w-xl">
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
    <div class="flex items-center gap-4 mb-6">
        <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center">
            <i class="fas fa-user text-emerald-600 text-2xl"></i>
        </div>
        <div>
            <h2 class="text-xl font-bold text-slate-800">{{ $client->nom }} {{ $client->prenom }}</h2>
            <p class="text-slate-400 text-sm">{{ $client->email }}</p>
        </div>
    </div>
    <dl class="grid grid-cols-2 gap-4 text-sm">
        <div><dt class="text-slate-400">Téléphone</dt><dd class="font-medium">{{ $client->telephone ?? '—' }}</dd></div>
        <div><dt class="text-slate-400">Adresse</dt><dd class="font-medium">{{ $client->adresse ?? '—' }}</dd></div>
        <div><dt class="text-slate-400">Budget min</dt><dd class="font-medium">{{ number_format($client->budget_min??0,0,',',' ') }} FCFA</dd></div>
        <div><dt class="text-slate-400">Budget max</dt><dd class="font-medium">{{ number_format($client->budget_max??0,0,',',' ') }} FCFA</dd></div>
    </dl>
    <div class="flex gap-3 mt-6">
        <a href="{{ route('agent.clients.edit', $client) }}" class="bg-amber-500 text-white px-4 py-2 rounded-xl text-sm hover:opacity-90 transition">
            <i class="fas fa-edit mr-1"></i> Modifier
        </a>
        <a href="{{ route('agent.clients.index') }}" class="border border-gray-200 text-slate-600 px-4 py-2 rounded-xl text-sm hover:bg-gray-50 transition">← Retour</a>
    </div>
</div>
</div>
@endsection
