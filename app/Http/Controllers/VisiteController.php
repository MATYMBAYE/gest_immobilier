<?php

namespace App\Http\Controllers;

use App\Models\Visite;
use App\Models\Bien;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VisiteController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $visites = Visite::with(['client','bien','agent'])->latest()->paginate(15);
        } elseif ($user->role === 'agent') {
            $visites = Visite::with(['client','bien'])
                ->where('agent_id', $user->id)
                ->latest()->paginate(15);
        } else {
            // client — on cherche le profil client lié
            $clientProfile = \App\Models\Client::where('user_id', $user->id)->first();
            $visites = $clientProfile
                ? Visite::with(['bien','agent'])->where('client_id', $clientProfile->id)->latest()->paginate(15)
                : collect();
        }

        $view = $user->role === 'agent' ? 'agent.visites.index' : 'client.visites.index';
        return view($view, compact('visites'));
    }

    public function create()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            $biens   = Bien::where('statut','Disponible')->get();
            $clients = Client::all();
            $agents  = User::where('role','agent')->get();
        } else {
            $biens   = Bien::where('agent_id', $user->id)->where('statut','Disponible')->get();
            $clients = Client::where('agent_id', $user->id)->get();
            $agents  = collect([$user]);
        }
        $view = $user->role === 'agent' ? 'agent.visites.create' : 'admin.visites.create';
        return view($view, compact('biens','clients','agents'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'client_id'   => 'required|exists:clients,id',
            'bien_id'     => 'required|exists:biens,id',
            'agent_id'    => 'required|exists:users,id',
            'date_visite' => 'required|date',
            'heure'       => 'nullable|string',
            'statut'      => 'nullable|string',
            'rapport'     => 'nullable|string',
        ]);

        Visite::create($validated);

        $route = $user->role === 'agent' ? 'agent.visites.index' : 'visites.index';
        return redirect()->route($route)->with('success', 'Visite planifiée avec succès');
    }

    public function show(Visite $visite)
    {
        $visite->load(['client','bien','agent']);
        $view = Auth::user()->role === 'agent' ? 'agent.visites.show' : 'admin.visites.show';
        return view($view, compact('visite'));
    }

    public function edit(Visite $visite)
    {
        $user = Auth::user();
        $biens   = Bien::all();
        $clients = Client::all();
        $agents  = User::where('role','agent')->get();
        $view = $user->role === 'agent' ? 'agent.visites.edit' : 'admin.visites.edit';
        return view($view, compact('visite','biens','clients','agents'));
    }

    public function update(Request $request, Visite $visite)
    {
        $user = Auth::user();
        $request->validate([
            'date_visite' => 'required|date',
            'statut'      => 'required|string',
            'rapport'     => 'nullable|string',
        ]);

        $visite->update($request->only(['date_visite','heure','statut','rapport']));

        $route = $user->role === 'agent' ? 'agent.visites.index' : 'visites.index';
        return redirect()->route($route)->with('success', 'Visite mise à jour');
    }

    public function destroy(Visite $visite)
    {
        $user = Auth::user();
        $visite->delete();
        $route = $user->role === 'agent' ? 'agent.visites.index' : 'visites.index';
        return redirect()->route($route)->with('success', 'Visite supprimée');
    }
}
