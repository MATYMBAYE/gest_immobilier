@extends('layouts.app')
@section('title','Modifier le Bien')
@section('page-title','Modifier le Bien')
@section('page-subtitle','Mettre à jour les informations du bien')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
        <form action="{{ route('biens.update', $bien) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Type de bien</label>
                    <select name="type" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d]">
                        @foreach(['Appartement','Villa','Bureau','Terrain','Commerce'] as $t)
                            <option {{ $bien->type==$t?'selected':'' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Type de transaction</label>
                    <select name="transaction" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#14204d]">
                        <option {{ $bien->transaction=='Vente'?'selected':'' }}>Vente</option>
                        <option {{ $bien->transaction=='Location'?'selected':'' }}>Location</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Surface (m²)</label>
                    <input type="number" name="surface" value="{{ $bien->surface }}"
                           class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Prix (FCFA)</label>
                    <input type="number" name="prix" value="{{ $bien->prix }}"
                           class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Adresse</label>
                <input type="text" name="adresse" value="{{ $bien->adresse }}"
                       class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Quartier</label>
                    <input type="text" name="quartier" value="{{ $bien->quartier }}"
                           class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Statut</label>
                    <select name="statut" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
                        @foreach(['Disponible','Réservé','Vendu','Loué','Archivé'] as $s)
                            <option {{ $bien->statut==$s?'selected':'' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Latitude</label>
                    <input type="text" name="latitude" value="{{ $bien->latitude }}"
                           class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Longitude</label>
                    <input type="text" name="longitude" value="{{ $bien->longitude }}"
                           class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
                </div>
            </div>

            @php $photos = $bien->getMedia('photos'); @endphp
            @if($photos->count())
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Photos actuelles</label>
                <div class="flex gap-3 flex-wrap">
                    @foreach($photos as $photo)
                        <img src="{{ $photo->getUrl('thumb') }}" class="w-24 h-24 object-cover rounded-xl shadow-sm border">
                    @endforeach
                </div>
            </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Remplacer les photos</label>
                <input type="file" name="photos[]" multiple accept="image/*"
                       class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm bg-slate-50">
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-[#14204d] text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:opacity-90 transition flex items-center gap-2">
                    <i class="fas fa-save"></i> Mettre à jour
                </button>
                <a href="{{ route('biens.index') }}" class="border border-slate-300 text-slate-700 px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-slate-50 transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
