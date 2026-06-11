
@extends('layouts.app')
@section('title','Dashboard Agent')
@section('page-title','Mon Tableau de bord')
@section('page-subtitle','Vos activités et statistiques')

@section('content')
<div class="space-y-8">
    <div class="grid grid-cols-3 gap-5">
        @foreach([
            ['Mes Biens','fa-building','bg-blue-500',$mes_biens],
            ['Mes Visites','fa-calendar-check','bg-emerald-500',$mes_visites],
            ['Mes Transactions','fa-exchange-alt','bg-purple-500',$mes_transactions],
        ] as $card)
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 {{ $card[2] }} rounded-xl flex items-center justify-center">
                    <i class="fas {{ $card[1] }} text-white text-lg"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide">{{ $card[0] }}</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $card[3] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h3 class="font-semibold text-slate-700 mb-4">Mes dernières visites</h3>
            @forelse($dernieres_visites as $v)
            <div class="flex items-center gap-3 py-2 border-b last:border-0 text-sm">
                <i class="fas fa-calendar text-purple-400"></i>
                <span class="flex-1">{{ $v->client?->nom }} — {{ $v->bien?->adresse }}</span>
                <span class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($v->date_visite)->format('d/m') }}</span>
                <span class="text-xs px-2 py-0.5 rounded-full {{ $v->statut==='Réalisée'?'bg-emerald-100 text-emerald-600':'bg-amber-100 text-amber-600' }}">{{ $v->statut ?? 'Planifiée' }}</span>
            </div>
            @empty
            <p class="text-slate-400 text-sm">Aucune visite récente</p>
            @endforelse
            <a href="{{ route('agent.visites.index') }}" class="block text-center mt-4 text-sm text-[#14204d] hover:underline">Voir toutes →</a>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h3 class="font-semibold text-slate-700 mb-4">Mes derniers biens</h3>
            @forelse($derniers_biens as $b)
            <div class="flex items-center gap-3 py-2 border-b last:border-0 text-sm">
                <i class="fas fa-building text-blue-400"></i>
                <span class="flex-1">{{ $b->adresse }} ({{ $b->type }})</span>
                <span class="text-xs font-medium text-slate-700">{{ number_format($b->prix,0,',',' ') }} FCFA</span>
                <span class="text-xs px-2 py-0.5 rounded-full {{ $b->statut==='Disponible'?'bg-emerald-100 text-emerald-600':'bg-gray-100 text-gray-500' }}">{{ $b->statut }}</span>
            </div>
            @empty
            <p class="text-slate-400 text-sm">Aucun bien récent</p>
            @endforelse
            <a href="{{ route('agent.biens.index') }}" class="block text-center mt-4 text-sm text-[#14204d] hover:underline">Voir tous →</a>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach([
            ['Ajouter un bien','agent.biens.create','fa-plus-circle','bg-blue-600'],
            ['Nouveau client','agent.clients.create','fa-user-plus','bg-emerald-600'],
            ['Planifier visite','agent.visites.create','fa-calendar-plus','bg-purple-600'],
            ['Transaction','agent.transactions.create','fa-file-invoice','bg-amber-600'],
        ] as $a)
        <a href="{{ route($a[1]) }}"
           class="{{ $a[3] }} text-white rounded-xl p-4 flex items-center gap-3 hover:opacity-90 transition shadow-sm">
            <i class="fas {{ $a[2] }} text-xl"></i>
            <span class="font-medium text-sm">{{ $a[0] }}</span>
        </a>
        @endforeach
    </div>
</div>
@endsection
