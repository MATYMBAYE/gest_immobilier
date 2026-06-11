
@extends('layouts.app')
@section('title','Mes Visites')
@section('page-title','Mes Visites')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-3 text-left">Bien</th>
                <th class="px-6 py-3 text-left">Agent</th>
                <th class="px-6 py-3 text-left">Date</th>
                <th class="px-6 py-3 text-left">Statut</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($visites as $v)
            <tr class="hover:bg-slate-50">
                <td class="px-6 py-4 font-medium">{{ $v->bien?->adresse ?? '—' }}</td>
                <td class="px-6 py-4 text-slate-500">{{ $v->agent?->name ?? '—' }}</td>
                <td class="px-6 py-4">{{ \Carbon\Carbon::parse($v->date_visite)->format('d/m/Y') }}</td>
                <td class="px-6 py-4">
                    <span class="text-xs px-2 py-1 rounded-full {{ $v->statut==='Réalisée'?'bg-emerald-100 text-emerald-600':($v->statut==='Annulée'?'bg-red-100 text-red-500':'bg-amber-100 text-amber-600') }}">
                        {{ $v->statut ?? 'Planifiée' }}
                    </span>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-6 py-10 text-center text-slate-400">Aucune visite planifiée</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
