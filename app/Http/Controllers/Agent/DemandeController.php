<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Demande;
use App\Models\Message;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DemandeController extends Controller
{
    public function index()
    {
        $demandes = Demande::where('agent_id', auth()->id())
            ->with(['bien', 'client', 'messages'])
            ->latest()
            ->get();

        return view('agent.demandes.index', compact('demandes'));
    }

    public function show(Demande $demande)
{
    abort_unless($demande->agent_id === auth()->id(), 403);
    $demande->load(['bien', 'client', 'messages.expediteur', 'messages.contrat']);

    // Transactions de ce client avec cet agent (avec ou sans contrat déjà généré)
    $transactions = Transaction::where('agent_id', auth()->id())
        ->where('client_id', $demande->client_id)
        ->with('contrat', 'bien')
        ->latest()
        ->get();

    return view('agent.demandes.show', compact('demande', 'transactions'));
}

public function reply(Request $request, Demande $demande)
{
    abort_unless($demande->agent_id === auth()->id(), 403);

    $request->validate([
        'contenu'        => 'nullable|string|max:1000',
        'lien'           => 'nullable|url',
        'transaction_id' => 'nullable|exists:transactions,id',
    ]);

    if (!$request->contenu && !$request->lien && !$request->transaction_id) {
        return back()->withErrors(['contenu' => 'Veuillez écrire un message, un lien ou joindre un contrat.']);
    }

    $contratId = null;

    if ($request->transaction_id) {
        $transaction = Transaction::where('agent_id', auth()->id())
            ->where('id', $request->transaction_id)
            ->firstOrFail();

        $contrat = $transaction->contrat;

        // Génère le contrat automatiquement s'il n'existe pas encore
        if (!$contrat) {
            $annee = now()->year;
            $count = \App\Models\Contrat::whereYear('created_at', $annee)->count() + 1;

            $contrat = \App\Models\Contrat::create([
                'transaction_id' => $transaction->id,
                'numero'         => sprintf('SH-%d-%04d', $annee, $count),
                'type'           => $transaction->type === 'Location' ? 'Contrat de Bail' : 'Contrat de Vente',
                'statut'         => 'Brouillon',
            ]);
        }

        $contratId = $contrat->id;
    }

    Message::create([
        'demande_id' => $demande->id,
        'user_id'    => auth()->id(),
        'contenu'    => $request->contenu,
        'lien'       => $request->lien,
        'contrat_id' => $contratId,
    ]);

    if ($demande->statut === 'En attente') {
        $demande->update(['statut' => 'En cours']);
    }

    return back()->with('success', 'Réponse envoyée au client.');
}
}