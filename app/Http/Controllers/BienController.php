<?php

namespace App\Http\Controllers;

use App\Models\Bien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BienController extends Controller
{
    public function index(Request $request)
{
    $user  = Auth::user();
    $query = Bien::query();

    if ($user->role === 'admin') {
        // Admin voit tout
    } elseif ($user->role === 'agent') {
        $query->where('agent_id', $user->id);
    } else {
        // Client : biens disponibles + filtres
        $query->where('statut', 'Disponible');
        if ($request->type)        $query->where('type', $request->type);
        if ($request->transaction) $query->where('transaction', $request->transaction);
        if ($request->prix_max)    $query->where('prix', '<=', $request->prix_max);
        if ($request->quartier)    $query->where('quartier', $request->quartier);

        // ===========================================================
        // FILTRE GÉOGRAPHIQUE — rayon en km autour d'un point GPS
        // ?lat=14.74&lng=-17.51&distance=5
        // ===========================================================
        if ($request->filled('lat') && $request->filled('lng')) {
            $lat      = (float) $request->lat;
            $lng      = (float) $request->lng;
            $distance = (float) ($request->distance ?? 10);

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
        }
    }

    if (!$request->filled('lat')) {
        $query->latest();
    }

    $biens = $query->get();

    if ($user->role === 'agent') {
        return view('agent.biens.index', compact('biens'));
    } elseif ($user->role === 'client') {
        // Liste des quartiers distincts pour le filtre
        $quartiers = Bien::where('statut', 'Disponible')
            ->whereNotNull('quartier')
            ->distinct()
            ->orderBy('quartier')
            ->pluck('quartier');

        return view('client.biens.index', compact('biens', 'quartiers'));
    }

    return view('admin.biens.index', compact('biens'));
}

    public function create()
    {
        $user = Auth::user();
        $view = $user->role === 'agent' ? 'agent.biens.create' : 'admin.biens.create';
        return view($view);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'type'        => 'required',
            'transaction' => 'required',
            'surface'     => 'required|numeric',
            'prix'        => 'required|numeric',
            'adresse'     => 'required',
            'quartier'    => 'required',
            'statut'      => 'required',
            'photos.*'    => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $bien = Bien::create([
            'type'        => $request->type,
            'transaction' => $request->transaction,
            'surface'     => $request->surface,
            'prix'        => $request->prix,
            'adresse'     => $request->adresse,
            'quartier'    => $request->quartier,
            'latitude'    => $request->latitude,
            'longitude'   => $request->longitude,
            'statut'      => $request->statut,
            'agent_id'    => $user->id, // toujours lier l'agent
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $bien->addMedia($photo)->toMediaCollection('photos');
            }
        }

        $route = $user->role === 'agent' ? 'agent.biens.index' : 'biens.index';
        return redirect()->route($route)->with('success', 'Bien ajouté avec succès');
    }

    public function show(Bien $bien)
    {
        $user = Auth::user();
        $view = match($user->role) {
            'agent'  => 'agent.biens.show',
            'client' => 'client.biens.show',
            default  => 'admin.biens.show',
        };
        return view($view, compact('bien'));
    }

    public function edit(Bien $bien)
    {
        $user = Auth::user();
        $view = $user->role === 'agent' ? 'agent.biens.edit' : 'admin.biens.edit';
        return view($view, compact('bien'));
    }

    public function update(Request $request, Bien $bien)
    {
        $user = Auth::user();

        $request->validate([
            'type'        => 'required',
            'transaction' => 'required',
            'surface'     => 'required|numeric',
            'prix'        => 'required|numeric',
            'adresse'     => 'required',
            'quartier'    => 'required',
            'statut'      => 'required',
            'photos.*'    => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $bien->update([
            'type'        => $request->type,
            'transaction' => $request->transaction,
            'surface'     => $request->surface,
            'prix'        => $request->prix,
            'adresse'     => $request->adresse,
            'quartier'    => $request->quartier,
            'latitude'    => $request->latitude,
            'longitude'   => $request->longitude,
            'statut'      => $request->statut,
        ]);

        if ($request->hasFile('photos')) {
            $bien->clearMediaCollection('photos');
            foreach ($request->file('photos') as $photo) {
                $bien->addMedia($photo)->toMediaCollection('photos');
            }
        }

        $route = $user->role === 'agent' ? 'agent.biens.index' : 'biens.index';
        return redirect()->route($route)->with('success', 'Bien mis à jour avec succès');
    }

    public function destroy(Bien $bien)
    {
        $user = Auth::user();
        $bien->delete();
        $route = $user->role === 'agent' ? 'agent.biens.index' : 'biens.index';
        return redirect()->route($route)->with('success', 'Bien supprimé');
    }
}
