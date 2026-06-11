
@extends('layouts.app')
@section('title','Détail client')
@section('page-title','Fiche client')

@section('content')
<div class="max-w-2xl space-y-6">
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
            <div><dt class="text-slate-400">Type préféré</dt><dd class="font-medium">{{ $client->type_pref ?? '—' }}</dd></div>
            <div><dt class="text-slate-400">Agent référent</dt><dd class="font-medium">{{ $client->agent?->name ?? '—' }}</dd></div>
        </dl>
        <div class="flex gap-3 mt-6">
            <a href="{{ route('clients.edit', $client) }}" class="bg-amber-500 text-white px-4 py-2 rounded-xl text-sm hover:opacity-90 transition">
                <i class="fas fa-edit mr-1"></i> Modifier
            </a>
            <a href="{{ route('clients.index') }}" class="border border-gray-200 text-slate-600 px-4 py-2 rounded-xl text-sm hover:bg-gray-50 transition">
                ← Retour
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-slate-700 mb-4">Historique des visites</h3>
        @forelse($client->visites as $v)
        <div class="flex items-center gap-3 py-2 border-b last:border-0">
            <i class="fas fa-calendar-check text-purple-400"></i>
            <span class="text-sm">{{ $v->bien?->adresse ?? 'Bien supprimé' }}</span>
            <span class="ml-auto text-xs text-slate-400">{{ \Carbon\Carbon::parse($v->date_visite)->format('d/m/Y') }}</span>
            <span class="text-xs px-2 py-0.5 rounded-full {{ $v->statut==='Réalisée'?'bg-emerald-100 text-emerald-600':($v->statut==='Annulée'?'bg-red-100 text-red-500':'bg-amber-100 text-amber-600') }}">{{ $v->statut }}</span>
        </div>
        @empty
        <p class="text-slate-400 text-sm">Aucune visite</p>
        @endforelse
    </div>
</div>
@endsection
