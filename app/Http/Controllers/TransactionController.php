<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Bien;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $transactions = Transaction::with(['bien','client','agent'])->latest()->paginate(15);
        } else {
            $transactions = Transaction::with(['bien','client'])
                ->where('agent_id', $user->id)
                ->latest()->paginate(15);
        }

        $view = $user->role === 'agent' ? 'agent.transactions.index' : 'admin.transactions.index';
        return view($view, compact('transactions'));
    }

    public function create()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            $biens   = Bien::all();
            $clients = Client::all();
            $agents  = User::where('role','agent')->get();
        } else {
            $biens   = Bien::where('agent_id', $user->id)->get();
            $clients = Client::where('agent_id', $user->id)->get();
            $agents  = collect([$user]);
        }
        $view = $user->role === 'agent' ? 'agent.transactions.create' : 'admin.transactions.create';
        return view($view, compact('biens','clients','agents'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'bien_id'          => 'required|exists:biens,id',
            'client_id'        => 'required|exists:clients,id',
            'agent_id'         => 'required|exists:users,id',
            'montant'          => 'required|numeric|min:0',
            'commission'       => 'nullable|numeric|min:0',
            'date_transaction' => 'required|date',
            'type'             => 'nullable|string',
        ]);

        Transaction::create($validated);

        // Marquer le bien comme vendu/loué
        $bien = Bien::find($validated['bien_id']);
        if ($bien) {
            $statut = ($validated['type'] ?? 'Vente') === 'Location' ? 'Loué' : 'Vendu';
            $bien->update(['statut' => $statut]);
        }

        $route = $user->role === 'agent' ? 'agent.transactions.index' : 'transactions.index';
        return redirect()->route($route)->with('success', 'Transaction enregistrée avec succès');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['bien','client','agent']);
        $view = Auth::user()->role === 'agent' ? 'agent.transactions.show' : 'admin.transactions.show';
        return view($view, compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        $biens   = Bien::all();
        $clients = Client::all();
        $agents  = User::where('role','agent')->get();
        $view = Auth::user()->role === 'agent' ? 'agent.transactions.edit' : 'admin.transactions.edit';
        return view($view, compact('transaction','biens','clients','agents'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $user = Auth::user();
        $request->validate([
            'montant'          => 'required|numeric|min:0',
            'commission'       => 'nullable|numeric|min:0',
            'date_transaction' => 'required|date',
        ]);

        $transaction->update($request->only(['montant','commission','date_transaction','type']));

        $route = $user->role === 'agent' ? 'agent.transactions.index' : 'transactions.index';
        return redirect()->route($route)->with('success', 'Transaction mise à jour');
    }

    public function destroy(Transaction $transaction)
    {
        $user = Auth::user();
        $transaction->delete();
        $route = $user->role === 'agent' ? 'agent.transactions.index' : 'transactions.index';
        return redirect()->route($route)->with('success', 'Transaction supprimée');
    }
}
