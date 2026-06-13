<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\Disponibilite;
use Illuminate\Http\Request;

class DisponibiliteController extends Controller
{
    public function index(Bien $bien)
    {
        $this->autoriser($bien);
        $disponibilites = $bien->disponibilites()->get();
        return view('agent.biens.disponibilites', compact('bien', 'disponibilites'));
    }

    public function store(Request $request, Bien $bien)
    {
        $this->autoriser($bien);

        $request->validate([
            'jours'       => 'required|array|min:1',
            'jours.*'     => 'integer|between:0,6',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin'   => 'required|date_format:H:i|after:heure_debut',
        ]);

        foreach ($request->jours as $jour) {
            $exists = Disponibilite::where('bien_id', $bien->id)
                ->where('jour', $jour)
                ->where('heure_debut', $request->heure_debut)
                ->where('heure_fin', $request->heure_fin)
                ->exists();

            if (!$exists) {
                Disponibilite::create([
                    'bien_id'     => $bien->id,
                    'jour'        => $jour,
                    'heure_debut' => $request->heure_debut,
                    'heure_fin'   => $request->heure_fin,
                    'actif'       => true,
                ]);
            }
        }

        return redirect()
            ->route('agent.biens.disponibilites.index', $bien)
            ->with('success', count($request->jours) . ' créneau(x) ajouté(s) avec succès.');
    }

    public function destroy(Bien $bien, Disponibilite $disponibilite)
    {
        $this->autoriser($bien);
        $disponibilite->delete();
        return redirect()
            ->route('agent.biens.disponibilites.index', $bien)
            ->with('success', 'Créneau supprimé.');
    }

    private function autoriser(Bien $bien): void
    {
        $user = auth()->user();
        if ($user->role !== 'admin' && $bien->agent_id !== $user->id) {
            abort(403, 'Accès refusé.');
        }
    }
}