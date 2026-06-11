@extends('layouts.app')
@section('title','Nouveau Client')
@section('page-title','Ajouter un Client')
@section('page-subtitle','Enregistrer un nouveau client')

@section('content')
<div class="max-w-2xl">
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
<form method="POST" action="{{ route('clients.store') }}" class="space-y-5">
    @csrf
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nom <span class="text-red-500">*</span></label>
            <input type="text" name="nom" value="{{ old('nom') }}" placeholder="Diallo"
                   class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d]">
            @error('nom')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Prénom</label>
            <input type="text" name="prenom" value="{{ old('prenom') }}" placeholder="Mamadou"
                   class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d]">
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Email <span class="text-red-500">*</span></label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="client@email.com"
               class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d]">
        @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Téléphone <span class="text-red-500">*</span></label>
        <input type="text" name="telephone" value="{{ old('telephone') }}" placeholder="77 123 45 67"
               class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d]">
        @error('telephone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Adresse</label>
        <input type="text" name="adresse" value="{{ old('adresse') }}" placeholder="Rue 10, Dakar"
               class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Agent référent</label>
        <select name="agent_id" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
            <option value="">-- Sélectionner un agent --</option>
            @foreach($agents as $agent)
                <option value="{{ $agent->id }}" {{ old('agent_id')==$agent->id?'selected':'' }}>{{ $agent->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Préférence type de bien</label>
        <select name="type_pref" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
            <option value="">-- Aucune préférence --</option>
            @foreach(['Appartement','Villa','Bureau','Terrain','Commerce'] as $t)
                <option value="{{ $t }}" {{ old('type_pref')==$t?'selected':'' }}>{{ $t }}</option>
            @endforeach
        </select>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Budget min (FCFA)</label>
            <input type="number" name="budget_min" value="{{ old('budget_min') }}"
                   class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Budget max (FCFA)</label>
            <input type="number" name="budget_max" value="{{ old('budget_max') }}"
                   class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
        </div>
    </div>
    <div class="flex gap-3 pt-2">
        <button type="submit" class="bg-[#14204d] text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:opacity-90 transition flex items-center gap-2">
            <i class="fas fa-save"></i> Enregistrer
        </button>
        <a href="{{ route('clients.index') }}" class="border border-slate-300 text-slate-700 px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-slate-50 transition">Annuler</a>
    </div>
</form>
</div>
</div>
@endsection
