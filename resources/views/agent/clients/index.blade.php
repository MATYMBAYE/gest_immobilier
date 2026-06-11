
@extends('layouts.app')
@section('title','Mes Clients')
@section('page-title','Mes Clients')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-lg font-semibold text-slate-700">{{ $clients->total() }} client(s)</h2>
    <a href="{{ route('agent.clients.create') }}" class="bg-[#1a3a2a] text-white px-4 py-2 rounded-xl text-sm font-medium hover:opacity-90 transition flex items-center gap-2">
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
                <th class="px-6 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($clients as $client)
            <tr class="hover:bg-slate-50">
                <td class="px-6 py-4 font-medium">{{ $client->nom }} {{ $client->prenom }}</td>
                <td class="px-6 py-4 text-slate-500">{{ $client->email }}</td>
                <td class="px-6 py-4">{{ $client->telephone }}</td>
                <td class="px-6 py-4 text-sm">{{ number_format($client->budget_min??0,0,',',' ') }} — {{ number_format($client->budget_max??0,0,',',' ') }} FCFA</td>
                <td class="px-6 py-4">
                    <div class="flex gap-2">
                        <a href="{{ route('agent.clients.show', $client) }}" class="text-blue-500 hover:text-blue-700"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('agent.clients.edit', $client) }}" class="text-amber-500 hover:text-amber-700"><i class="fas fa-edit"></i></a>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-10 text-center text-slate-400">Aucun client</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t">{{ $clients->links() }}</div>
</div>
@endsection
