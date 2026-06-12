<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\Visite;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;

class VisiteClientController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $clientProfile = Client::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nom'       => $user->name,
                'prenom'    => '',
                'email'     => $user->email,
                'telephone' => '',
                'agent_id'  => null,
            ]
        );

        $visites = Visite::with(['bien', 'agent'])
            ->where('client_id', $clientProfile->id)
            ->latest()
            ->paginate(10);

        $biens = Bien::where('statut', 'Disponible')->latest()->get();

        return view('client.visites.index', compact('visites', 'biens', 'clientProfile'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'bien_id'     => 'required|exists:biens,id',
            'date_visite' => 'required|date|after_or_equal:today',
            'heure'       => 'required|string',
        ]);

        $clientProfile = Client::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nom'       => $user->name,
                'prenom'    => '',
                'email'     => $user->email,
                'telephone' => '',
                'agent_id'  => null,
            ]
        );

        $conflit = Visite::where('bien_id', $request->bien_id)
            ->whereDate('date_visite', $request->date_visite)
            ->where('heure', $request->heure)
            ->whereNotIn('statut', ['Annulée'])
            ->exists();

        if ($conflit) {
            return back()->with('error', 'Ce créneau vient d\'être pris. Choisissez un autre horaire.')->withInput();
        }

        $bien    = Bien::findOrFail($request->bien_id);
        $agentId = $bien->agent_id ?? User::where('role', 'agent')->value('id');

        Visite::create([
            'client_id'   => $clientProfile->id,
            'bien_id'     => $request->bien_id,
            'agent_id'    => $agentId,
            'date_visite' => $request->date_visite,
            'heure'       => $request->heure,
            'statut'      => 'Planifiée',
        ]);

        return redirect()->route('client.visites.index')
            ->with('success', 'Visite planifiée ! L\'agence vous contactera pour confirmer.');
    }

    public function destroy(Visite $visite)
    {
        $user          = auth()->user();
        $clientProfile = Client::where('user_id', $user->id)->first();

        if (!$clientProfile || $visite->client_id !== $clientProfile->id) {
            return back()->with('error', 'Accès refusé.');
        }

        if ($visite->statut === 'Réalisée') {
            return back()->with('error', 'Impossible d\'annuler une visite déjà réalisée.');
        }

        $visite->update(['statut' => 'Annulée']);
        return redirect()->route('client.visites.index')->with('success', 'Visite annulée.');
    }
}