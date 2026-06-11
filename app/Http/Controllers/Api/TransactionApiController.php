<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Bien;
use Illuminate\Http\Request;

class TransactionApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Transaction::with(['bien','client','agent']);
        if ($user->role === 'agent') $query->where('agent_id', $user->id);
        return response()->json($query->latest()->paginate(15));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bien_id'          => 'required|exists:biens,id',
            'client_id'        => 'required|exists:clients,id',
            'agent_id'         => 'required|exists:users,id',
            'montant'          => 'required|numeric',
            'commission'       => 'nullable|numeric',
            'date_transaction' => 'required|date',
            'type'             => 'nullable|string',
        ]);

        $transaction = Transaction::create($validated);
        $bien = Bien::find($validated['bien_id']);
        if ($bien) {
            $bien->update(['statut' => ($validated['type'] ?? 'Vente') === 'Location' ? 'Loué' : 'Vendu']);
        }

        return response()->json($transaction, 201);
    }
}
