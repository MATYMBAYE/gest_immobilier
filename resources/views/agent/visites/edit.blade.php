
@extends('layouts.app')
@section('title','Modifier visite')
@section('page-title','Modifier la visite')

@section('content')
<div class="max-w-2xl">
<form method="POST" action="{{ route('agent.visites.update', $visite) }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 space-y-5">
    @csrf @method('PUT')
    <div class="bg-slate-50 rounded-xl p-4 text-sm text-slate-600">
        <p><strong>Client :</strong> {{ $visite->client?->nom }}</p>
        <p class="mt-1"><strong>Bien :</strong> {{ $visite->bien?->adresse }}</p>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Date *</label>
            <input type="date" name="date_visite" value="{{ old('date_visite', $visite->date_visite) }}" required
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Statut *</label>
            <select name="statut" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                @foreach(['Planifiée','Réalisée','Annulée'] as $s)
                <option value="{{ $s }}" {{ $visite->statut==$s?'selected':'' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Rapport</label>
        <textarea name="rapport" rows="4" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">{{ old('rapport', $visite->rapport) }}</textarea>
    </div>
    <div class="flex gap-3 pt-2">
        <button type="submit" class="bg-[#1a3a2a] text-white px-6 py-2.5 rounded-xl text-sm font-medium hover:opacity-90 transition">
            <i class="fas fa-save mr-2"></i>Mettre à jour
        </button>
        <a href="{{ route('agent.visites.index') }}" class="border border-gray-200 text-slate-600 px-6 py-2.5 rounded-xl text-sm hover:bg-gray-50 transition">Annuler</a>
    </div>
</form>
</div>
@endsection
