@extends('layouts.app')
@section('title','Biens Immobiliers')
@section('page-title','Biens Immobiliers')
@section('page-subtitle','Gestion de tous les biens')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-lg font-semibold text-slate-700">{{ count($biens) }} bien(s)</h2>
    <a href="{{ route('biens.create') }}" class="bg-[#14204d] text-white px-4 py-2 rounded-xl text-sm font-medium hover:opacity-90 transition flex items-center gap-2">
        <i class="fas fa-plus"></i> Ajouter un bien
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-3 text-left">Type</th>
                <th class="px-6 py-3 text-left">Adresse</th>
                <th class="px-6 py-3 text-left">Transaction</th>
                <th class="px-6 py-3 text-left">Surface</th>
                <th class="px-6 py-3 text-left">Prix</th>
                <th class="px-6 py-3 text-left">Statut</th>
                <th class="px-6 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($biens as $bien)
            <tr class="hover:bg-slate-50">
                <td class="px-6 py-4 font-medium text-slate-800">{{ $bien->type }}</td>
                <td class="px-6 py-4">
                    <p class="font-medium text-slate-700">{{ $bien->adresse }}</p>
                    <p class="text-xs text-slate-400">{{ $bien->quartier }}</p>
                </td>
                <td class="px-6 py-4">
                    <span class="text-xs px-2 py-1 rounded-full {{ $bien->transaction==='Location'?'bg-blue-100 text-blue-600':'bg-purple-100 text-purple-600' }}">
                        {{ $bien->transaction }}
                    </span>
                </td>
                <td class="px-6 py-4 text-slate-500">{{ $bien->surface }} m²</td>
                <td class="px-6 py-4 font-medium">{{ number_format($bien->prix,0,',',' ') }} FCFA</td>
                <td class="px-6 py-4">
                    <span class="text-xs px-2 py-1 rounded-full
                        {{ $bien->statut==='Disponible'?'bg-emerald-100 text-emerald-600':
                          ($bien->statut==='Réservé'?'bg-amber-100 text-amber-600':
                          ($bien->statut==='Vendu'||$bien->statut==='Loué'?'bg-blue-100 text-blue-600':'bg-gray-100 text-gray-500')) }}">
                        {{ $bien->statut }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex gap-2">
                        <a href="{{ route('biens.show', $bien) }}" class="text-blue-500 hover:text-blue-700"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('biens.edit', $bien) }}" class="text-amber-500 hover:text-amber-700"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('biens.destroy', $bien) }}" onsubmit="return confirm('Supprimer ce bien ?')">
                            @csrf @method('DELETE')
                            <button class="text-red-400 hover:text-red-600"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-6 py-10 text-center text-slate-400">Aucun bien enregistré</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
