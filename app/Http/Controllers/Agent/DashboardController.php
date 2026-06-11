<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\Visite;
use App\Models\Transaction;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Agent uses user_id directly for biens/visites/transactions
        $agentId = $user->id;

        return view('agent.dashboard', [
            'mes_biens'          => Bien::where('agent_id', $agentId)->count(),
            'mes_visites'        => Visite::where('agent_id', $agentId)->count(),
            'mes_transactions'   => Transaction::where('agent_id', $agentId)->count(),
            'dernieres_visites'  => Visite::with(['client','bien'])
                                        ->where('agent_id', $agentId)
                                        ->latest()->take(5)->get(),
            'derniers_biens'     => Bien::where('agent_id', $agentId)
                                        ->latest()->take(5)->get(),
        ]);
    }
}
