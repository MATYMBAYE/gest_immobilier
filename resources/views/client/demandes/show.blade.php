@extends('layouts.app')
@section('title','Conversation')
@section('page-title', $demande->bien->adresse)
@section('page-subtitle', $demande->bien->quartier.' — '.$demande->bien->type)

@section('content')
<div class="max-w-3xl mx-auto space-y-5">

    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-2xl text-sm">
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
    </div>
    @endif

    {{-- En-tête --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
        <div>
            <p class="text-xs text-slate-400 uppercase tracking-wide">Statut de la demande</p>
            <span class="text-sm px-3 py-1 rounded-full font-medium inline-block mt-1
                {{ $demande->statut === 'Validée' ? 'bg-emerald-100 text-emerald-600' :
                  ($demande->statut === 'En cours' ? 'bg-blue-100 text-blue-600' :
                  ($demande->statut === 'Clôturée' ? 'bg-slate-100 text-slate-500' : 'bg-amber-100 text-amber-600')) }}">
                {{ $demande->statut }}
            </span>
        </div>

        @if(!in_array($demande->statut, ['Validée','Clôturée']))
        <form method="POST" action="{{ route('client.demandes.valider', $demande) }}"
              onsubmit="return confirm('Confirmer que vous souhaitez ce bien ? L\'agent pourra ensuite vous transmettre le contrat.');">
            @csrf
            <button class="bg-emerald-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:opacity-90 transition flex items-center gap-2">
                <i class="fas fa-check"></i> Valider ce bien
            </button>
        </form>
        @endif
    </div>

    {{-- Conversation --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 space-y-4 max-h-[500px] overflow-y-auto">
        @foreach($demande->messages as $msg)
        <div class="flex {{ $msg->user_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
            <div class="max-w-[80%] rounded-2xl px-4 py-3 text-sm
                {{ $msg->user_id === auth()->id() ? 'bg-[#2d1a4a] text-white' : 'bg-slate-100 text-slate-700' }}">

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
                <a href="{{ route('client.contrats.download', $msg->contrat) }}"
                   class="mt-2 flex items-center gap-2 bg-white/10 rounded-xl px-3 py-2 text-xs font-semibold
                          {{ $msg->user_id === auth()->id() ? 'text-[#FED9B7]' : 'text-[#2d1a4a] bg-amber-50' }}">
                    <i class="fas fa-file-contract"></i>
                    Télécharger le contrat ({{ $msg->contrat->numero }})
                    <i class="fas fa-download ml-auto"></i>
                </a>
                @endif

                <p class="text-[10px] mt-1 opacity-60">
                    {{ $msg->user_id === auth()->id() ? 'Vous' : 'Agent' }} • {{ $msg->created_at->format('d/m H:i') }}
                </p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Répondre --}}
    @if($demande->statut !== 'Clôturée')
    <form method="POST" action="{{ route('client.demandes.reply', $demande) }}" class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 flex gap-3">
        @csrf
        <input type="text" name="contenu" required placeholder="Écrire un message..."
               class="flex-1 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#2d1a4a]">
        <button class="bg-[#2d1a4a] text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:opacity-90 transition">
            <i class="fas fa-paper-plane"></i>
        </button>
    </form>
    @endif

    <a href="{{ route('client.demandes.index') }}" class="text-sm text-slate-400 hover:text-slate-600">← Retour à mes demandes</a>
</div>
@endsection