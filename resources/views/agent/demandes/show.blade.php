@extends('layouts.app')
@section('title','Conversation')
@section('page-title', $demande->client->name)
@section('page-subtitle', $demande->bien->adresse.' — '.$demande->bien->quartier)

@section('content')
<div class="max-w-3xl mx-auto space-y-5">

    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-2xl text-sm">
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
    </div>
    @endif
    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-600 px-5 py-4 rounded-2xl text-sm">
        {{ $errors->first() }}
    </div>
    @endif

    {{-- En-tête --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
        <div>
            <p class="text-xs text-slate-400 uppercase tracking-wide">Statut</p>
            <span class="text-sm px-3 py-1 rounded-full font-medium inline-block mt-1
                {{ $demande->statut === 'Validée' ? 'bg-emerald-100 text-emerald-600' :
                  ($demande->statut === 'En cours' ? 'bg-blue-100 text-blue-600' :
                  ($demande->statut === 'Clôturée' ? 'bg-slate-100 text-slate-500' : 'bg-amber-100 text-amber-600')) }}">
                {{ $demande->statut }}
            </span>
            @if($demande->statut === 'Validée')
            <p class="text-xs text-emerald-600 mt-2"><i class="fas fa-check-circle"></i> Le client a validé ce bien — vous pouvez lui transmettre le contrat ci-dessous.</p>
            @endif
        </div>

        @if($demande->statut !== 'Clôturée')
        <form method="POST" action="{{ route('agent.demandes.cloturer', $demande) }}" onsubmit="return confirm('Clôturer cette demande ?');">
            @csrf
            <button class="border border-slate-300 text-slate-600 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-slate-50 transition">
                <i class="fas fa-lock"></i> Clôturer
            </button>
        </form>
        @endif
    </div>

    {{-- Conversation --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 space-y-4 max-h-[500px] overflow-y-auto">
        @foreach($demande->messages as $msg)
        <div class="flex {{ $msg->user_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
            <div class="max-w-[80%] rounded-2xl px-4 py-3 text-sm
                {{ $msg->user_id === auth()->id() ? 'bg-[#1a3a2a] text-white' : 'bg-slate-100 text-slate-700' }}">

                @if($msg->contenu)
                <p class="whitespace-pre-line">{{ $msg->contenu }}</p>
                @endif

                @if($msg->lien)
                <a href="{{ $msg->lien }}" target="_blank"
                   class="mt-2 inline-flex items-center gap-2 text-xs underline {{ $msg->user_id === auth()->id() ? 'text-[#FED9B7]' : 'text-blue-600' }}">
                    <i class="fas fa-link"></i> Ouvrir le lien
                </a>
                @endif

                @if($msg->contrat)
                <a href="{{ route('contrats.show', $msg->contrat->transaction) }}"
                   class="mt-2 flex items-center gap-2 bg-white/10 rounded-xl px-3 py-2 text-xs font-semibold
                          {{ $msg->user_id === auth()->id() ? 'text-[#FED9B7]' : 'text-[#1a3a2a] bg-amber-50' }}">
                    <i class="fas fa-file-contract"></i>
                    Contrat {{ $msg->contrat->numero }}
                </a>
                @endif

                <p class="text-[10px] mt-1 opacity-60">
                    {{ $msg->user_id === auth()->id() ? 'Vous' : $demande->client->name }} • {{ $msg->created_at->format('d/m H:i') }}
                </p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Répondre --}}
    @if($demande->statut !== 'Clôturée')
    <form method="POST" action="{{ route('agent.demandes.reply', $demande) }}" class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 space-y-3">
        @csrf
        <textarea name="contenu" rows="2" placeholder="Écrire un message..."
                  class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#1a3a2a]"></textarea>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <input type="url" name="lien" placeholder="Lien (optionnel) — ex: https://..."
                   class="border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#1a3a2a]">

           <select name="transaction_id" class="border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#1a3a2a]">
    <option value="">Joindre un contrat (optionnel)</option>
    @foreach($transactions as $transaction)
    <option value="{{ $transaction->id }}">
        {{ $transaction->contrat ? $transaction->contrat->numero : 'Transaction #'.$transaction->id }}
        — {{ $transaction->type }} — {{ number_format($transaction->montant,0,',',' ') }} FCFA
        @if($transaction->bien) ({{ $transaction->bien->adresse }}) @endif
    </option>
    @endforeach
</select>
        </div>

       @if($transactions->isEmpty())
<p class="text-xs text-slate-400">
    <i class="fas fa-info-circle"></i> Aucune transaction enregistrée pour ce client. Allez dans <strong>Transactions → Nouvelle transaction</strong>, créez-en une pour ce client et ce bien, puis revenez ici pour joindre le contrat.
</p>
@endif

        <button class="bg-[#1a3a2a] text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:opacity-90 transition flex items-center gap-2">
            <i class="fas fa-paper-plane"></i> Envoyer
        </button>
    </form>
    @endif

    <a href="{{ route('agent.demandes.index') }}" class="text-sm text-slate-400 hover:text-slate-600">← Retour aux demandes</a>
</div>
@endsection