@extends('layouts.app')
@section('title','Modifier Client')
@section('page-title','Modifier le Client')
@section('page-subtitle','Mettre à jour les informations')

@section('content')
<div class="max-w-2xl">
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
<form method="POST" action="{{ route('clients.update', $client) }}" class="space-y-5">
    @csrf @method('PUT')
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nom <span class="text-red-500">*</span></label>
            <input type="text" name="nom" value="{{ old('nom',$client->nom) }}"
                   class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
            @error('nom')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Prénom</label>
            <input type="text" name="prenom" value="{{ old('prenom',$client->prenom) }}"
                   class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email',$client->email) }}"
               class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
        @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Téléphone</label>
        <input type="text" name="telephone" value="{{ old('telephone',$client->telephone) }}"
               class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Adresse</label>
        <input type="text" name="adresse" value="{{ old('adresse',$client->adresse) }}"
               class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Agent référent</label>
        <select name="agent_id" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
            <option value="">-- Aucun agent --</option>
            @foreach($agents as $agent)
                <option value="{{ $agent->id }}" {{ $client->agent_id==$agent->id?'selected':'' }}>{{ $agent->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Préférence type</label>
        <select name="type_pref" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
            <option value="">-- Aucune --</option>
            @foreach(['Appartement','Villa','Bureau','Terrain','Commerce'] as $t)
                <option value="{{ $t }}" {{ $client->type_pref==$t?'selected':'' }}>{{ $t }}</option>
            @endforeach
        </select>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Budget min (FCFA)</label>
            <input type="number" name="budget_min" value="{{ old('budget_min',$client->budget_min) }}"
                   class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Budget max (FCFA)</label>
            <input type="number" name="budget_max" value="{{ old('budget_max',$client->budget_max) }}"
                   class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
        </div>
    </div>
    <div class="flex gap-3 pt-2">
        <button type="submit" class="bg-[#14204d] text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:opacity-90 transition flex items-center gap-2">
            <i class="fas fa-save"></i> Mettre à jour
        </button>
        <a href="{{ route('clients.index') }}" class="border border-slate-300 text-slate-700 px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-slate-50 transition">Annuler</a>
    </div>
</form>
</div>
</div>
@endsection
