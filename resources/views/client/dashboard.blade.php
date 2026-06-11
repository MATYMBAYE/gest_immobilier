
@extends('layouts.app')
@section('title','Dashboard Client')
@section('page-title','Mon Espace')
@section('page-subtitle','Bienvenue sur SenHabita')

@section('content')
<div class="space-y-8">
    <div class="grid grid-cols-2 gap-5">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center">
                    <i class="fas fa-building text-white text-lg"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase">Biens disponibles</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $biens_disponibles }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-purple-500 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar text-white text-lg"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase">Mes visites</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $mes_visites }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <h3 class="font-semibold text-slate-700 mb-5">Mes dernières visites</h3>
        @forelse($dernieres_visites as $v)
        <div class="flex items-center gap-4 py-3 border-b last:border-0 text-sm">
            <div class="w-9 h-9 bg-purple-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-calendar-check text-purple-500 text-xs"></i>
            </div>
            <div class="flex-1">
                <p class="font-medium text-slate-700">{{ $v->bien?->adresse ?? 'Bien non disponible' }}</p>
                <p class="text-xs text-slate-400">{{ $v->bien?->quartier }} • {{ $v->bien?->type }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($v->date_visite)->format('d/m/Y') }}</p>
                <span class="text-xs px-2 py-0.5 rounded-full mt-1 inline-block
                    {{ $v->statut==='Réalisée'?'bg-emerald-100 text-emerald-600':($v->statut==='Annulée'?'bg-red-100 text-red-500':'bg-amber-100 text-amber-600') }}">
                    {{ $v->statut ?? 'Planifiée' }}
                </span>
            </div>
        </div>
        @empty
        <p class="text-slate-400 text-sm">Vous n'avez pas encore de visites planifiées.</p>
        @endforelse
    </div>

    <div class="bg-gradient-to-r from-[#2d1a4a] to-[#14204d] rounded-2xl p-6 text-white">
        <h3 class="font-semibold mb-2">Trouver votre bien idéal</h3>
        <p class="text-white/70 text-sm mb-4">Parcourez notre catalogue de biens disponibles à Dakar et partout au Sénégal.</p>
        <a href="{{ route('client.biens.index') }}" class="inline-block bg-white text-[#14204d] font-semibold px-5 py-2 rounded-xl text-sm hover:opacity-90 transition">
            <i class="fas fa-search mr-2"></i>Rechercher des biens
        </a>
    </div>
</div>
@endsection
