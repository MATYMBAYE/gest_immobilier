
@extends('layouts.app')
@section('title','Nouvelle transaction')
@section('page-title','Enregistrer une transaction')

@section('content')
<div class="max-w-2xl">
<form method="POST" action="{{ route('agent.transactions.store') }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 space-y-5">
    @csrf
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Bien *</label>
            <select name="bien_id" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                <option value="">— Sélectionner —</option>
                @foreach($biens as $b)
                <option value="{{ $b->id }}" {{ old('bien_id')==$b->id?'selected':'' }}>{{ $b->adresse }} — {{ number_format($b->prix,0,',',' ') }} FCFA</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Client *</label>
            <select name="client_id" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                <option value="">— Sélectionner —</option>
                @foreach($clients as $c)
                <option value="{{ $c->id }}" {{ old('client_id')==$c->id?'selected':'' }}>{{ $c->nom }} {{ $c->prenom }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <input type="hidden" name="agent_id" value="{{ auth()->id() }}">
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Type *</label>
            <select name="type" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                <option value="Vente">Vente</option>
                <option value="Location">Location</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Date *</label>
            <input type="date" name="date_transaction" value="{{ old('date_transaction', date('Y-m-d')) }}" required
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
        </div>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Montant (FCFA) *</label>
            <input type="number" name="montant" value="{{ old('montant') }}" required step="1000"
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Commission (FCFA)</label>
            <input type="number" name="commission" value="{{ old('commission') }}" step="1000"
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
        </div>
    </div>
    <div class="flex gap-3 pt-2">
        <button type="submit" class="bg-[#1a3a2a] text-white px-6 py-2.5 rounded-xl text-sm font-medium hover:opacity-90 transition">
            <i class="fas fa-save mr-2"></i>Enregistrer
        </button>
        <a href="{{ route('agent.transactions.index') }}" class="border border-gray-200 text-slate-600 px-6 py-2.5 rounded-xl text-sm hover:bg-gray-50 transition">Annuler</a>
    </div>
</form>
</div>
@endsection
