
@extends('layouts.app')
@section('title','Planifier une visite')
@section('page-title','Planifier une visite')

@section('content')
<div class="max-w-2xl">
<form method="POST" action="{{ route('visites.store') }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 space-y-5">
    @csrf
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Client *</label>
        <select name="client_id" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d] outline-none">
            <option value="">— Sélectionner —</option>
            @foreach($clients as $c)
            <option value="{{ $c->id }}" {{ old('client_id')==$c->id?'selected':'' }}>{{ $c->nom }} {{ $c->prenom }}</option>
            @endforeach
        </select>
        @error('client_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Bien *</label>
        <select name="bien_id" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d] outline-none">
            <option value="">— Sélectionner —</option>
            @foreach($biens as $b)
            <option value="{{ $b->id }}" {{ old('bien_id')==$b->id?'selected':'' }}>{{ $b->adresse }} ({{ $b->type }})</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Agent *</label>
        <select name="agent_id" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d] outline-none">
            <option value="">— Sélectionner —</option>
            @foreach($agents as $a)
            <option value="{{ $a->id }}" {{ old('agent_id')==$a->id?'selected':'' }}>{{ $a->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Date *</label>
            <input type="date" name="date_visite" value="{{ old('date_visite') }}" required
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d] outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Statut</label>
            <select name="statut" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d] outline-none">
                @foreach(['Planifiée','Réalisée','Annulée'] as $s)
                <option value="{{ $s }}" {{ old('statut')==$s?'selected':'' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Notes / Rapport</label>
        <textarea name="rapport" rows="3" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d] outline-none">{{ old('rapport') }}</textarea>
    </div>
    <div class="flex gap-3 pt-2">
        <button type="submit" class="bg-[#14204d] text-white px-6 py-2.5 rounded-xl text-sm font-medium hover:opacity-90 transition">
            <i class="fas fa-save mr-2"></i>Enregistrer
        </button>
        <a href="{{ route('visites.index') }}" class="border border-gray-200 text-slate-600 px-6 py-2.5 rounded-xl text-sm hover:bg-gray-50 transition">Annuler</a>
    </div>
</form>
</div>
@endsection
