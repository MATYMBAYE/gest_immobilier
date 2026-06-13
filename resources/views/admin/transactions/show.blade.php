
@extends('layouts.app')
@section('title','Détail transaction')
@section('page-title','Détail transaction')

@section('content')
<div class="max-w-xl">
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 space-y-4">
    <dl class="grid grid-cols-2 gap-4 text-sm">
        <div><dt class="text-slate-400">Bien</dt><dd class="font-medium">{{ $transaction->bien?->adresse ?? '—' }}</dd></div>
        <div><dt class="text-slate-400">Client</dt><dd class="font-medium">{{ $transaction->client?->nom }} {{ $transaction->client?->prenom }}</dd></div>
        <div><dt class="text-slate-400">Agent</dt><dd class="font-medium">{{ $transaction->agent?->name ?? '—' }}</dd></div>
        <div><dt class="text-slate-400">Type</dt><dd><span class="text-xs px-2 py-1 rounded-full {{ $transaction->type==='Location'?'bg-blue-100 text-blue-600':'bg-emerald-100 text-emerald-600' }}">{{ $transaction->type ?? 'Vente' }}</span></dd></div>
        <div><dt class="text-slate-400">Montant</dt><dd class="font-bold text-lg">{{ number_format($transaction->montant,0,',',' ') }} FCFA</dd></div>
        <div><dt class="text-slate-400">Commission</dt><dd class="font-medium text-emerald-600">{{ number_format($transaction->commission??0,0,',',' ') }} FCFA</dd></div>
        <div><dt class="text-slate-400">Date</dt><dd class="font-medium">{{ \Carbon\Carbon::parse($transaction->date_transaction)->format('d/m/Y') }}</dd></div>
    </dl>
    <div class="flex gap-3 pt-2">
        <a href="{{ route('transactions.edit', $transaction) }}" class="bg-amber-500 text-white px-4 py-2 rounded-xl text-sm hover:opacity-90 transition">
            <i class="fas fa-edit mr-1"></i> Modifier
        </a>
        <a href="{{ route('contrats.show', $transaction) }}"
   class="bg-amber-500 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:opacity-90 flex items-center gap-2">
    <i class="fas fa-file-contract"></i> Contrat
</a>
        <a href="{{ route('transactions.index') }}" class="border border-gray-200 text-slate-600 px-4 py-2 rounded-xl text-sm hover:bg-gray-50 transition">← Retour</a>
    </div>
</div>
</div>
@endsection
