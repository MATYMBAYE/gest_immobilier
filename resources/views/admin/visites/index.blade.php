
@extends('layouts.app')
@section('title','Visites')
@section('page-title','Gestion des Visites')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-lg font-semibold text-slate-700">{{ $visites->total() }} visite(s)</h2>
    <a href="{{ route('visites.create') }}" class="bg-[#14204d] text-white px-4 py-2 rounded-xl text-sm font-medium hover:opacity-90 transition flex items-center gap-2">
        <i class="fas fa-calendar-plus"></i> Planifier
    </a>
</div>
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-3 text-left">Client</th>
                <th class="px-6 py-3 text-left">Bien</th>
                <th class="px-6 py-3 text-left">Agent</th>
                <th class="px-6 py-3 text-left">Date</th>
                <th class="px-6 py-3 text-left">Statut</th>
                <th class="px-6 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($visites as $v)
            <tr class="hover:bg-slate-50">
                <td class="px-6 py-4 font-medium">{{ $v->client?->nom }} {{ $v->client?->prenom }}</td>
                <td class="px-6 py-4 text-slate-500">{{ $v->bien?->adresse ?? '—' }}</td>
                <td class="px-6 py-4 text-slate-500">{{ $v->agent?->name ?? '—' }}</td>
                <td class="px-6 py-4">{{ \Carbon\Carbon::parse($v->date_visite)->format('d/m/Y') }}</td>
                <td class="px-6 py-4">
                    <span class="text-xs px-2 py-1 rounded-full font-medium
                        {{ $v->statut==='Réalisée'?'bg-emerald-100 text-emerald-600':($v->statut==='Annulée'?'bg-red-100 text-red-500':'bg-amber-100 text-amber-600') }}">
                        {{ $v->statut ?? 'Planifiée' }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex gap-2">
                        <a href="{{ route('visites.show', $v) }}" class="text-blue-500 hover:text-blue-700"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('visites.edit', $v) }}" class="text-amber-500 hover:text-amber-700"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('visites.destroy', $v) }}" onsubmit="return confirm('Supprimer ?')">
                            @csrf @method('DELETE')
                            <button class="text-red-400 hover:text-red-600"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-10 text-center text-slate-400">Aucune visite</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t">{{ $visites->links() }}</div>
</div>
@endsection
