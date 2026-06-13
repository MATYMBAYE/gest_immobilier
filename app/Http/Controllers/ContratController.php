<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Contrat;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ContratController extends Controller
{
    public function show(Transaction $transaction)
    {
        $this->autoriser($transaction);

        $transaction->load(['bien', 'client', 'agent']);
        $contrat = $transaction->contrat ?? $this->genererContrat($transaction);

        $routePrefix = auth()->user()->role === 'agent' ? 'agent.' : '';

        return view('contrats.show', compact('transaction', 'contrat', 'routePrefix'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $this->autoriser($transaction);

        $request->validate([
            'clauses_particulieres' => 'nullable|string|max:5000',
        ]);

        $contrat = $transaction->contrat ?? $this->genererContrat($transaction);
        $contrat->update([
            'clauses_particulieres' => $request->clauses_particulieres,
        ]);

        return back()->with('success', 'Contrat mis à jour avec succès.');
    }

    public function download(Transaction $transaction)
    {
        $this->autoriser($transaction);

        $transaction->load(['bien', 'client', 'agent']);
        $contrat = $transaction->contrat ?? $this->genererContrat($transaction);

        $pdf = Pdf::loadView('contrats.pdf', compact('transaction', 'contrat'))
                   ->setPaper('a4');

        $contrat->update([
            'statut'    => 'Généré',
            'genere_le' => now(),
        ]);

        return $pdf->download('Contrat-' . $contrat->numero . '.pdf');
    }

    private function genererContrat(Transaction $transaction): Contrat
    {
        $annee = now()->year;
        $count = Contrat::whereYear('created_at', $annee)->count() + 1;
        $numero = sprintf('SH-%d-%04d', $annee, $count);

        return Contrat::create([
            'transaction_id' => $transaction->id,
            'numero'         => $numero,
            'type'           => $transaction->type === 'Location' ? 'Contrat de Bail' : 'Contrat de Vente',
            'statut'         => 'Brouillon',
        ]);
    }

    private function autoriser(Transaction $transaction): void
    {
        $user = auth()->user();

        if ($user->role === 'agent' && $transaction->agent_id !== $user->id) {
            abort(403, 'Accès refusé.');
        }

        if ($user->role === 'client') {
            abort(403, 'Accès refusé.');
        }
    }
    public function downloadForClient(Contrat $contrat)
{
    $transaction = $contrat->transaction;

    abort_unless($transaction->client_id === auth()->id(), 403);

    $transaction->load(['bien', 'client', 'agent']);

    $pdf = Pdf::loadView('contrats.pdf', compact('transaction', 'contrat'))->setPaper('a4');

    return $pdf->download('Contrat-' . $contrat->numero . '.pdf');
}
}
