<?php

namespace App\Http\Controllers;

use App\Models\Bien;

class PublicController extends Controller
{
    /**
     * Page d'accueil — affiche 4 biens disponibles en vedette
     */
    public function home()
    {
        $featured = Bien::where('statut', 'Disponible')
            ->with('agent')
            ->latest()
            ->take(4)
            ->get();

        return view('home', compact('featured'));
    }

    /**
     * Détail public d'un bien — accessible sans connexion
     */
    public function show(Bien $bien)
    {
        $bien->load('agent');

        // Suggestions : autres biens disponibles du même type
        $similaires = Bien::where('statut', 'Disponible')
            ->where('id', '!=', $bien->id)
            ->where('type', $bien->type)
            ->take(3)
            ->get();

        return view('public.biens.show', compact('bien', 'similaires'));
    }
}