<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\Client;
use App\Models\Visite;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return response()->json([
                'biens_total'       => Bien::count(),
                'biens_disponibles' => Bien::where('statut','Disponible')->count(),
                'biens_reserves'    => Bien::where('statut','Réservé')->count(),
                'biens_vendus'      => Bien::whereIn('statut',['Vendu','Loué'])->count(),
                'clients_total'     => Client::count(),
                'visites_planifiees'=> Visite::where('statut','Planifiée')->count(),
                'visites_realisees' => Visite::where('statut','Réalisée')->count(),
                'transactions_total'=> Transaction::count(),
                'chiffre_affaires'  => Transaction::sum('montant'),
                'commissions_total' => Transaction::sum('commission'),
            ]);
        }

        return response()->json([
            'mes_biens'       => Bien::where('agent_id',$user->id)->count(),
            'mes_clients'     => Client::where('agent_id',$user->id)->count(),
            'mes_visites'     => Visite::where('agent_id',$user->id)->count(),
            'mes_transactions'=> Transaction::where('agent_id',$user->id)->count(),
        ]);
    }
}
