<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\Demande;
use App\Models\Message;
use Illuminate\Http\Request;

class DemandeController extends Controller
{
    public function index()
    {
        $demandes = Demande::where('client_id', auth()->id())
            ->with(['bien', 'agent', 'messages'])
            ->latest()
            ->get();

        return view('client.demandes.index', compact('demandes'));
    }

    public function store(Request $request, Bien $bien)
    {
        $request->validate(['message' => 'required|string|max:1000']);

        $demande = Demande::create([
            'bien_id'         => $bien->id,
            'client_id'       => auth()->id(),
            'agent_id'        => $bien->agent_id,
            'message_initial' => $request->message,
            'statut'          => 'En attente',
        ]);

        Message::create([
            'demande_id' => $demande->id,
            'user_id'    => auth()->id(),
            'contenu'    => $request->message,
        ]);

        return redirect()->route('client.demandes.show', $demande)
            ->with('success', 'Votre demande a été envoyée à l\'agent.');
    }

    public function show(Demande $demande)
    {
        abort_unless($demande->client_id === auth()->id(), 403);
        $demande->load(['bien', 'agent', 'messages.expediteur', 'messages.contrat']);

        return view('client.demandes.show', compact('demande'));
    }

    public function reply(Request $request, Demande $demande)
    {
        abort_unless($demande->client_id === auth()->id(), 403);
        $request->validate(['contenu' => 'required|string|max:1000']);

        Message::create([
            'demande_id' => $demande->id,
            'user_id'    => auth()->id(),
            'contenu'    => $request->contenu,
        ]);

        if ($demande->statut === 'En attente') {
            $demande->update(['statut' => 'En cours']);
        }

        return back()->with('success', 'Message envoyé.');
    }

    public function valider(Demande $demande)
    {
        abort_unless($demande->client_id === auth()->id(), 403);

        $demande->update(['statut' => 'Validée']);

        Message::create([
            'demande_id' => $demande->id,
            'user_id'    => auth()->id(),
            'contenu'    => "✅ Le client a validé ce bien et souhaite poursuivre la transaction.",
        ]);

        return back()->with('success', 'Bien validé ! L\'agent a été notifié et pourra vous transmettre le contrat.');
    }
}