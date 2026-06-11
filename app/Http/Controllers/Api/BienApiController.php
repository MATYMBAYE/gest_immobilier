<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use Illuminate\Http\Request;

class BienApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Bien::with('agent');

        if ($user->role === 'agent') {
            $query->where('agent_id', $user->id);
        } elseif ($user->role === 'client') {
            $query->where('statut', 'Disponible');
            if ($request->type)        $query->where('type', $request->type);
            if ($request->transaction) $query->where('transaction', $request->transaction);
            if ($request->prix_max)    $query->where('prix', '<=', $request->prix_max);
        }

        return response()->json($query->latest()->paginate(15));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type'        => 'required|string',
            'transaction' => 'required|string',
            'surface'     => 'required|numeric',
            'prix'        => 'required|numeric',
            'adresse'     => 'required|string',
            'quartier'    => 'required|string',
            'statut'      => 'required|string',
            'latitude'    => 'nullable|numeric',
            'longitude'   => 'nullable|numeric',
        ]);

        $validated['agent_id'] = $request->user()->id;
        $bien = Bien::create($validated);

        return response()->json($bien, 201);
    }

    public function show(Bien $bien)
    {
        return response()->json($bien->load('agent'));
    }

    public function update(Request $request, Bien $bien)
    {
        $user = $request->user();
        if ($user->role === 'agent' && $bien->agent_id !== $user->id) {
            return response()->json(['message' => 'Accès refusé'], 403);
        }

        $bien->update($request->only(['type','transaction','surface','prix','adresse','quartier','statut','latitude','longitude']));
        return response()->json($bien);
    }

    public function destroy(Request $request, Bien $bien)
    {
        $user = $request->user();
        if ($user->role === 'agent' && $bien->agent_id !== $user->id) {
            return response()->json(['message' => 'Accès refusé'], 403);
        }
        $bien->delete();
        return response()->json(['message' => 'Bien supprimé']);
    }
}
