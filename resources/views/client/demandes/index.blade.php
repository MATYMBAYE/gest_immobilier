@extends('layouts.app')
@section('title','Mes demandes')
@section('page-title','Mes demandes')
@section('page-subtitle','Suivi de vos échanges avec les agents')

@section('content')
<div class="max-w-4xl mx-auto space-y-4">

    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-2xl text-sm">
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
    </div>
    @endif

    @forelse($demandes as $demande)
    <a href="{{ route('client.demandes.show', $demande) }}"
       class="block bg-white rounded-2xl shadow-sm border border-slate-100 p-5 hover:shadow-md transition">
        <div class="flex items-center justify-between mb-2">
            <p class="font-semibold text-slate-800">{{ $demande->bien->adresse }}</p>
            <span class="text-xs px-3 py-1 rounded-full font-medium
                {{ $demande->statut === 'Validée' ? 'bg-emerald-100 text-emerald-600' :
                  ($demande->statut === 'En cours' ? 'bg-blue-100 text-blue-600' :
                  ($demande->statut === 'Clôturée' ? 'bg-slate-100 text-slate-500' : 'bg-amber-100 text-amber-600')) }}">
                {{ $demande->statut }}
            </span>
        </div>
        <p class="text-sm text-slate-400 mb-2">{{ $demande->bien->quartier }} — {{ $demande->bien->type }}</p>
        <p class="text-sm text-slate-500 line-clamp-1">{{ $demande->messages->last()->contenu ?? $demande->message_initial }}</p>
        <p class="text-xs text-slate-300 mt-2">{{ $demande->updated_at->diffForHumans() }}</p>
    </a>
    @empty
    <div class="text-center py-16 text-slate-400">
        <i class="fas fa-comments text-5xl mb-4"></i>
        <p>Vous n'avez encore fait aucune demande.</p>
        <a href="{{ route('client.biens.index') }}" class="text-[#2d1a4a] underline text-sm mt-2 inline-block">Parcourir les biens</a>
    </div>
    @endforelse
</div>
@endsection