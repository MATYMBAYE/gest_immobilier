<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Client::query();
        if ($user->role === 'agent') $query->where('agent_id', $user->id);
        return response()->json($query->latest()->paginate(15));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'        => 'required|string',
            'prenom'     => 'nullable|string',
            'email'      => 'required|email|unique:clients,email',
            'telephone'  => 'required|string',
            'adresse'    => 'nullable|string',
            'budget_min' => 'nullable|numeric',
            'budget_max' => 'nullable|numeric',
        ]);
        $validated['agent_id'] = $request->user()->id;
        return response()->json(Client::create($validated), 201);
    }

    public function show(Client $client) { return response()->json($client); }

    public function update(Request $request, Client $client)
    {
        $client->update($request->only(['nom','prenom','email','telephone','adresse','budget_min','budget_max']));
        return response()->json($client);
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return response()->json(['message' => 'Client supprimé']);
    }
}
