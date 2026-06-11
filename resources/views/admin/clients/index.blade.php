
@extends('layouts.app')
@section('title','Clients')
@section('page-title','Gestion des Clients')
@section('page-subtitle','Liste complète des clients')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-lg font-semibold text-slate-700">{{ $clients->total() }} client(s)</h2>
    <a href="{{ route('clients.create') }}" class="bg-[#14204d] text-white px-4 py-2 rounded-xl text-sm font-medium hover:opacity-90 transition flex items-center gap-2">
        <i class="fas fa-user-plus"></i> Nouveau client
    </a>
</div>
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-3 text-left">Nom</th>
                <th class="px-6 py-3 text-left">Email</th>
                <th class="px-6 py-3 text-left">Téléphone</th>
                <th class="px-6 py-3 text-left">Budget</th>
                <th class="px-6 py-3 text-left">Agent</th>
                <th class="px-6 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($clients as $client)
            <tr class="hover:bg-slate-50">
                <td class="px-6 py-4 font-medium text-slate-800">{{ $client->nom }} {{ $client->prenom }}</td>
                <td class="px-6 py-4 text-slate-500">{{ $client->email }}</td>
                <td class="px-6 py-4">{{ $client->telephone }}</td>
                <td class="px-6 py-4 text-sm">
                    @if($client->budget_min || $client->budget_max)
                        {{ number_format($client->budget_min??0,0,',',' ') }} — {{ number_format($client->budget_max??0,0,',',' ') }} FCFA
                    @else <span class="text-slate-400">—</span> @endif
                </td>
                <td class="px-6 py-4 text-slate-500">{{ $client->agent?->name ?? '—' }}</td>
                <td class="px-6 py-4">
                    <div class="flex gap-2">
                        <a href="{{ route('clients.show', $client) }}" class="text-blue-500 hover:text-blue-700"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('clients.edit', $client) }}" class="text-amber-500 hover:text-amber-700"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('clients.destroy', $client) }}" onsubmit="return confirm('Supprimer ?')">
                            @csrf @method('DELETE')
                            <button class="text-red-400 hover:text-red-600"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-10 text-center text-slate-400">Aucun client</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t">{{ $clients->links() }}</div>
</div>
@endsection
