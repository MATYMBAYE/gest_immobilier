<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\Visite;
use App\Models\Client;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Find client profile linked to this user
        $clientProfile = Client::where('user_id', $user->id)->first();

        $dernieres_visites = $clientProfile
            ? Visite::with(['bien','agent'])
                ->where('client_id', $clientProfile->id)
                ->latest()->take(5)->get()
            : collect();

        return view('client.dashboard', [
            'biens_disponibles' => Bien::where('statut', 'Disponible')->count(),
            'mes_visites'       => $clientProfile
                ? Visite::where('client_id', $clientProfile->id)->count()
                : 0,
            'dernieres_visites' => $dernieres_visites,
        ]);
    }
}
