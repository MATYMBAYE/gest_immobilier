
@extends('layouts.app')
@section('title','Modifier transaction')
@section('page-title','Modifier la transaction')

@section('content')
<div class="max-w-2xl">
<form method="POST" action="{{ route('transactions.update', $transaction) }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 space-y-5">
    @csrf @method('PUT')
    <div class="bg-slate-50 rounded-xl p-4 text-sm text-slate-600">
        <p><strong>Bien :</strong> {{ $transaction->bien?->adresse }}</p>
        <p class="mt-1"><strong>Client :</strong> {{ $transaction->client?->nom }}</p>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Montant (FCFA) *</label>
            <input type="number" name="montant" value="{{ old('montant', $transaction->montant) }}" required
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d] outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Commission (FCFA)</label>
            <input type="number" name="commission" value="{{ old('commission', $transaction->commission) }}"
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d] outline-none">
        </div>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Type</label>
            <select name="type" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d] outline-none">
                @foreach(['Vente','Location'] as $t)
                <option value="{{ $t }}" {{ $transaction->type==$t?'selected':'' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Date *</label>
            <input type="date" name="date_transaction" value="{{ old('date_transaction', $transaction->date_transaction) }}" required
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d] outline-none">
        </div>
    </div>
    <div class="flex gap-3 pt-2">
        <button type="submit" class="bg-[#14204d] text-white px-6 py-2.5 rounded-xl text-sm font-medium hover:opacity-90 transition">
            <i class="fas fa-save mr-2"></i>Mettre à jour
        </button>
        <a href="{{ route('transactions.index') }}" class="border border-gray-200 text-slate-600 px-6 py-2.5 rounded-xl text-sm hover:bg-gray-50 transition">Annuler</a>
    </div>
</form>
</div>
@endsection
