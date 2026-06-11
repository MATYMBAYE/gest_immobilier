<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\Client;
use App\Models\Visite;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'biens_count' => Bien::count(),
            'clients_count' => Client::count(),
            'visites_count' => Visite::count(),
            'transactions_count' => Transaction::count(),
            'revenus_commissions' => Transaction::sum('commission'),

            // Pour les graphiques
            'biens_disponibles' => Bien::where('statut', 'Disponible')->count(),
            'biens_reserves' => Bien::where('statut', 'Réservé')->count(),
            'biens_vendus' => Bien::whereIn('statut', ['Vendu', 'Loué'])->count(),
            'biens_archives' => Bien::where('statut', 'Archivé')->count(),

            'transactions_months' => Transaction::selectRaw('MONTH(created_at) as mois')
                ->groupBy('mois')->pluck('mois'),
            'transactions_values' => Transaction::selectRaw('SUM(montant) as total')
                ->groupByRaw('MONTH(created_at)')->pluck('total'),
        ]);
    }
}
