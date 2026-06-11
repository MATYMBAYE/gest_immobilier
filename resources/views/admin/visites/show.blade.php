
@extends('layouts.app')
@section('title','Détail visite')
@section('page-title','Détail de la visite')

@section('content')
<div class="max-w-xl">
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 space-y-4">
    <dl class="grid grid-cols-2 gap-4 text-sm">
        <div><dt class="text-slate-400">Client</dt><dd class="font-medium">{{ $visite->client?->nom }} {{ $visite->client?->prenom }}</dd></div>
        <div><dt class="text-slate-400">Agent</dt><dd class="font-medium">{{ $visite->agent?->name ?? '—' }}</dd></div>
        <div><dt class="text-slate-400">Bien</dt><dd class="font-medium">{{ $visite->bien?->adresse ?? '—' }}</dd></div>
        <div><dt class="text-slate-400">Date</dt><dd class="font-medium">{{ \Carbon\Carbon::parse($visite->date_visite)->format('d/m/Y') }}</dd></div>
        <div><dt class="text-slate-400">Statut</dt>
            <dd><span class="text-xs px-2 py-1 rounded-full {{ $visite->statut==='Réalisée'?'bg-emerald-100 text-emerald-600':($visite->statut==='Annulée'?'bg-red-100 text-red-500':'bg-amber-100 text-amber-600') }}">{{ $visite->statut }}</span></dd>
        </div>
    </dl>
    @if($visite->rapport)
    <div class="bg-slate-50 rounded-xl p-4">
        <p class="text-xs text-slate-400 mb-1">Rapport</p>
        <p class="text-sm text-slate-700">{{ $visite->rapport }}</p>
    </div>
    @endif
    <div class="flex gap-3 pt-2">
        <a href="{{ route('visites.edit', $visite) }}" class="bg-amber-500 text-white px-4 py-2 rounded-xl text-sm hover:opacity-90 transition">
            <i class="fas fa-edit mr-1"></i> Modifier
        </a>
        <a href="{{ route('visites.index') }}" class="border border-gray-200 text-slate-600 px-4 py-2 rounded-xl text-sm hover:bg-gray-50 transition">← Retour</a>
    </div>
</div>
</div>
@endsection
