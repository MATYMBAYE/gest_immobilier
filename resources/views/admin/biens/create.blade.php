@extends('layouts.app')
@section('title','Ajouter un Bien')
@section('page-title','Ajouter un Bien')
@section('page-subtitle','Enregistrer un nouveau bien immobilier')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
        <form action="{{ route('biens.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Type de bien</label>
                    <select name="type" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d] focus:border-transparent">
                        @foreach(['Appartement','Villa','Bureau','Terrain','Commerce'] as $t)
                            <option {{ old('type')==$t?'selected':'' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                    @error('type')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Type de transaction</label>
                    <select name="transaction" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d] focus:border-transparent">
                        <option {{ old('transaction')=='Vente'?'selected':'' }}>Vente</option>
                        <option {{ old('transaction')=='Location'?'selected':'' }}>Location</option>
                    </select>
                    @error('transaction')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Surface (m²)</label>
                    <input type="number" name="surface" value="{{ old('surface') }}" placeholder="ex: 120"
                           class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d] focus:border-transparent">
                    @error('surface')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Prix (FCFA)</label>
                    <input type="number" name="prix" value="{{ old('prix') }}" placeholder="ex: 45000000"
                           class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d] focus:border-transparent">
                    @error('prix')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Adresse complète</label>
                <input type="text" name="adresse" value="{{ old('adresse') }}" placeholder="ex: Rue 10, Cité Keur Gorgui"
                       class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d] focus:border-transparent">
                @error('adresse')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Quartier</label>
                    <input type="text" name="quartier" value="{{ old('quartier') }}" placeholder="ex: Almadies"
                           class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d] focus:border-transparent">
                    @error('quartier')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Statut</label>
                    <select name="statut" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d] focus:border-transparent">
                        @foreach(['Disponible','Réservé','Vendu','Loué','Archivé'] as $s)
                            <option {{ old('statut')==$s?'selected':'' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Latitude (GPS)</label>
                    <input type="text" name="latitude" value="{{ old('latitude') }}" placeholder="ex: 14.7167"
                           class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Longitude (GPS)</label>
                    <input type="text" name="longitude" value="{{ old('longitude') }}" placeholder="ex: -17.4677"
                           class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Photos (plusieurs autorisées)</label>
                <input type="file" name="photos[]" multiple accept="image/*"
                       class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm bg-slate-50">
                <p class="text-xs text-slate-400 mt-1">JPG, PNG — max 2MB par photo</p>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-[#14204d] text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:opacity-90 transition flex items-center gap-2">
                    <i class="fas fa-save"></i> Enregistrer le bien
                </button>
                <a href="{{ route('biens.index') }}" class="border border-slate-300 text-slate-700 px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-slate-50 transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
