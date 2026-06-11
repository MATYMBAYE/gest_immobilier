
@extends('layouts.app')
@section('title','Modifier client')
@section('page-title','Modifier le client')

@section('content')
<div class="max-w-2xl">
<form method="POST" action="{{ route('agent.clients.update', $client) }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 space-y-5">
    @csrf @method('PUT')
    <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-sm font-medium text-slate-700 mb-1">Nom *</label>
            <input type="text" name="nom" value="{{ old('nom', $client->nom) }}" required
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-emerald-500"></div>
        <div><label class="block text-sm font-medium text-slate-700 mb-1">Prénom</label>
            <input type="text" name="prenom" value="{{ old('prenom', $client->prenom) }}"
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-emerald-500"></div>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-sm font-medium text-slate-700 mb-1">Email *</label>
            <input type="email" name="email" value="{{ old('email', $client->email) }}" required
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-emerald-500">
            @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
        <div><label class="block text-sm font-medium text-slate-700 mb-1">Téléphone</label>
            <input type="text" name="telephone" value="{{ old('telephone', $client->telephone) }}"
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-emerald-500"></div>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-sm font-medium text-slate-700 mb-1">Budget min</label>
            <input type="number" name="budget_min" value="{{ old('budget_min', $client->budget_min) }}"
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-emerald-500"></div>
        <div><label class="block text-sm font-medium text-slate-700 mb-1">Budget max</label>
            <input type="number" name="budget_max" value="{{ old('budget_max', $client->budget_max) }}"
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-emerald-500"></div>
    </div>
    <div class="flex gap-3 pt-2">
        <button type="submit" class="bg-[#1a3a2a] text-white px-6 py-2.5 rounded-xl text-sm font-medium hover:opacity-90 transition">
            <i class="fas fa-save mr-2"></i>Enregistrer
        </button>
        <a href="{{ route('agent.clients.index') }}" class="border border-gray-200 text-slate-600 px-6 py-2.5 rounded-xl text-sm hover:bg-gray-50 transition">Annuler</a>
    </div>
</form>
</div>
@endsection
