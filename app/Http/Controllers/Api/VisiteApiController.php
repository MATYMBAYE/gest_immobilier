<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Visite;
use App\Models\Bien;
use App\Models\Client;
use Illuminate\Http\Request;

class VisiteApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Visite::with(['bien','client','agent']);
        if ($user->role === 'agent') $query->where('agent_id', $user->id);
        return response()->json($query->latest()->paginate(15));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id'   => 'required|exists:clients,id',
            'bien_id'     => 'required|exists:biens,id',
            'agent_id'    => 'required|exists:users,id',
            'date_visite' => 'required|date',
            'heure'       => 'nullable|string',
            'statut'      => 'nullable|string',
            'rapport'     => 'nullable|string',
        ]);
        return response()->json(Visite::create($validated), 201);
    }

    public function update(Request $request, Visite $visite)
    {
        $visite->update($request->only(['date_visite','heure','statut','rapport']));
        return response()->json($visite);
    }
}
