<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use Illuminate\Http\Request;

class BienApiController extends Controller
{
    public function index(Request $request)
{
    $user  = $request->user();
    $query = Bien::with('agent');

    if ($user->role === 'agent') {
        $query->where('agent_id', $user->id);
    } elseif ($user->role === 'client') {
        $query->where('statut', 'Disponible');
        if ($request->type)        $query->where('type', $request->type);
        if ($request->transaction) $query->where('transaction', $request->transaction);
        if ($request->prix_max)    $query->where('prix', '<=', $request->prix_max);
        if ($request->quartier)    $query->where('quartier', $request->quartier);
    }

    // ===========================================================
    // FILTRE GÉOGRAPHIQUE — rayon en km autour d'un point GPS
    // GET /api/v1/biens?lat=14.74&lng=-17.51&distance=5
    // ===========================================================
    if ($request->filled('lat') && $request->filled('lng')) {
        $lat      = (float) $request->lat;
        $lng      = (float) $request->lng;
        $distance = (float) ($request->distance ?? 10); // km, défaut 10

        $query->whereNotNull('latitude')
              ->whereNotNull('longitude')
              ->selectRaw("
                  biens.*,
                  (
                      6371 * acos(
                          cos(radians(?))
                          * cos(radians(latitude))
                          * cos(radians(longitude) - radians(?))
                          + sin(radians(?))
                          * sin(radians(latitude))
                      )
                  ) AS distance
              ", [$lat, $lng, $lat])
              ->having('distance', '<=', $distance)
              ->orderBy('distance');
    } else {
        $query->latest();
    }

    return response()->json($query->paginate(15));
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
