
@extends('layouts.app')
@section('title','Transactions')
@section('page-title','Transactions')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-lg font-semibold text-slate-700">{{ $transactions->total() }} transaction(s)</h2>
    <a href="{{ route('transactions.create') }}" class="bg-[#14204d] text-white px-4 py-2 rounded-xl text-sm font-medium hover:opacity-90 transition flex items-center gap-2">
        <i class="fas fa-plus"></i> Nouvelle transaction
    </a>
</div>
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-3 text-left">Bien</th>
                <th class="px-6 py-3 text-left">Client</th>
                <th class="px-6 py-3 text-left">Agent</th>
                <th class="px-6 py-3 text-left">Type</th>
                <th class="px-6 py-3 text-left">Montant</th>
                <th class="px-6 py-3 text-left">Commission</th>
                <th class="px-6 py-3 text-left">Date</th>
                <th class="px-6 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($transactions as $t)
            <tr class="hover:bg-slate-50">
                <td class="px-6 py-4 font-medium text-slate-800">{{ $t->bien?->adresse ?? '—' }}</td>
                <td class="px-6 py-4 text-slate-500">{{ $t->client?->nom }} {{ $t->client?->prenom }}</td>
                <td class="px-6 py-4 text-slate-500">{{ $t->agent?->name ?? '—' }}</td>
                <td class="px-6 py-4">
                    <span class="text-xs px-2 py-1 rounded-full {{ $t->type==='Location'?'bg-blue-100 text-blue-600':'bg-emerald-100 text-emerald-600' }}">
                        {{ $t->type ?? 'Vente' }}
                    </span>
                </td>
                <td class="px-6 py-4 font-medium">{{ number_format($t->montant,0,',',' ') }} FCFA</td>
                <td class="px-6 py-4 text-emerald-600">{{ number_format($t->commission??0,0,',',' ') }} FCFA</td>
                <td class="px-6 py-4 text-slate-400">{{ \Carbon\Carbon::parse($t->date_transaction)->format('d/m/Y') }}</td>
                <td class="px-6 py-4">
                    <div class="flex gap-2">
                        <a href="{{ route('transactions.show', $t) }}" class="text-blue-500 hover:text-blue-700"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('transactions.edit', $t) }}" class="text-amber-500 hover:text-amber-700"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('transactions.destroy', $t) }}" onsubmit="return confirm('Supprimer ?')">
                            @csrf @method('DELETE')
                            <button class="text-red-400 hover:text-red-600"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="px-6 py-10 text-center text-slate-400">Aucune transaction</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t">{{ $transactions->links() }}</div>
</div>
@endsection
