@extends('layouts.app')
@section('title','Contrat')
@section('page-title','Contrat — '.$contrat->numero)
@section('page-subtitle', $contrat->type)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-2xl text-sm flex items-center gap-2">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    {{-- En-tête --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide">Référence</p>
                <p class="text-lg font-bold text-[#14204d]">{{ $contrat->numero }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide">Type</p>
                <p class="text-sm font-semibold text-slate-700">{{ $contrat->type }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide">Statut</p>
                <span class="text-xs px-3 py-1 rounded-full font-medium {{ $contrat->statut === 'Généré' ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600' }}">
                    {{ $contrat->statut }}
                </span>
            </div>
            <a href="{{ route($routePrefix.'contrats.download', $transaction) }}"
               class="bg-[#14204d] text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:opacity-90 transition flex items-center gap-2">
                <i class="fas fa-download"></i> Télécharger le PDF
            </a>
        </div>
    </div>

    {{-- Récapitulatif --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
        <h2 class="font-semibold text-slate-800 mb-4">Récapitulatif de la transaction</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-slate-50 rounded-xl p-4">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Bien</p>
                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $transaction->bien->adresse ?? '—' }}</p>
                <p class="text-xs text-slate-400">{{ $transaction->bien->type ?? '' }} • {{ $transaction->bien->quartier ?? '' }}</p>
            </div>
            <div class="bg-slate-50 rounded-xl p-4">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Client</p>
                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $transaction->client->prenom ?? '' }} {{ $transaction->client->nom ?? '—' }}</p>
                <p class="text-xs text-slate-400">{{ $transaction->client->telephone ?? '' }}</p>
            </div>
            <div class="bg-slate-50 rounded-xl p-4">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Agent</p>
                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $transaction->agent->name ?? '—' }}</p>
            </div>
            <div class="bg-slate-50 rounded-xl p-4">
                <p class="text-xs text-slate-500 uppercase tracking-wide">Montant</p>
                <p class="text-sm font-semibold text-slate-800 mt-1">{{ number_format($transaction->montant, 0, ',', ' ') }} FCFA</p>
            </div>
        </div>
    </div>

    {{-- Clauses particulières --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
        <h2 class="font-semibold text-slate-800 mb-2">Clauses particulières</h2>
        <p class="text-xs text-slate-400 mb-4">Ces clauses seront ajoutées au document PDF, en plus des clauses standards.</p>
        <form method="POST" action="{{ route($routePrefix.'contrats.update', $transaction) }}" class="space-y-4">
            @csrf @method('PUT')
            <textarea name="clauses_particulieres" rows="6"
                      placeholder="Ex : Le bien est livré avec les équipements suivants : ..."
                      class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#14204d] focus:border-transparent">{{ old('clauses_particulieres', $contrat->clauses_particulieres) }}</textarea>
            <button type="submit" class="bg-[#14204d] text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:opacity-90 transition flex items-center gap-2">
                <i class="fas fa-save"></i> Enregistrer
            </button>
        </form>
    </div>

</div>
@endsection