
@extends('layouts.app')
@section('title','Modifier transaction')
@section('page-title','Modifier la transaction')

@section('content')
<div class="max-w-xl">
<form method="POST" action="{{ route('agent.transactions.update', $transaction) }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 space-y-5">
    @csrf @method('PUT')
    <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-sm font-medium text-slate-700 mb-1">Montant *</label>
            <input type="number" name="montant" value="{{ old('montant', $transaction->montant) }}" required
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-emerald-500"></div>
        <div><label class="block text-sm font-medium text-slate-700 mb-1">Commission</label>
            <input type="number" name="commission" value="{{ old('commission', $transaction->commission) }}"
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-emerald-500"></div>
    </div>
    <div><label class="block text-sm font-medium text-slate-700 mb-1">Date *</label>
        <input type="date" name="date_transaction" value="{{ old('date_transaction', $transaction->date_transaction) }}" required
               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-emerald-500"></div>
    <div class="flex gap-3 pt-2">
        <button type="submit" class="bg-[#1a3a2a] text-white px-6 py-2.5 rounded-xl text-sm font-medium hover:opacity-90 transition">Mettre à jour</button>
        <a href="{{ route('agent.transactions.index') }}" class="border border-gray-200 text-slate-600 px-6 py-2.5 rounded-xl text-sm hover:bg-gray-50 transition">Annuler</a>
    </div>
</form>
</div>
@endsection
