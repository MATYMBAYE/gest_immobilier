<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Agent\DashboardController as AgentDashboardController;
use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use App\Http\Controllers\BienController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VisiteController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/annonces/{bien}', [PublicController::class, 'show'])->name('biens.public.show');
// Profil utilisateur
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ============================================================
// ADMIN
// ============================================================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::resource('biens', BienController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('visites', VisiteController::class);
    Route::resource('transactions', TransactionController::class);
    Route::get('/transactions/{transaction}/contrat', [\App\Http\Controllers\ContratController::class, 'show'])->name('contrats.show');
    Route::put('/transactions/{transaction}/contrat', [\App\Http\Controllers\ContratController::class, 'update'])->name('contrats.update');
    Route::get('/transactions/{transaction}/contrat/download', [\App\Http\Controllers\ContratController::class, 'download'])->name('contrats.download');
    Route::get('/reporting', function () {
        $biens_disponibles = \App\Models\Bien::where('statut','Disponible')->count();
        $biens_reserves    = \App\Models\Bien::where('statut','Réservé')->count();
        $biens_vendus      = \App\Models\Bien::whereIn('statut',['Vendu','Loué'])->count();
        $agents            = \App\Models\User::where('role','agent')->withCount(['agent as biens_count' => function($q){ }])->get();
        $revenus_mensuels  = \App\Models\Transaction::selectRaw('MONTH(created_at) as mois, SUM(montant) as total')
                                ->groupByRaw('MONTH(created_at)')->pluck('total','mois');
        return view('admin.reporting', compact('biens_disponibles','biens_reserves','biens_vendus','agents','revenus_mensuels'));
    })->name('reporting.index');
});

// ============================================================
// AGENT
// ============================================================
Route::middleware(['auth', 'role:agent'])->group(function () {
    Route::get('/agent/dashboard', [AgentDashboardController::class, 'index'])
        ->name('agent.dashboard');

    Route::resource('agent/biens', BienController::class)
        ->names([
            'index'   => 'agent.biens.index',
            'create'  => 'agent.biens.create',
            'store'   => 'agent.biens.store',
            'show'    => 'agent.biens.show',
            'edit'    => 'agent.biens.edit',
            'update'  => 'agent.biens.update',
            'destroy' => 'agent.biens.destroy',
        ]);

    Route::resource('agent/clients', ClientController::class)
        ->names([
            'index'   => 'agent.clients.index',
            'create'  => 'agent.clients.create',
            'store'   => 'agent.clients.store',
            'show'    => 'agent.clients.show',
            'edit'    => 'agent.clients.edit',
            'update'  => 'agent.clients.update',
            'destroy' => 'agent.clients.destroy',
        ]);

    Route::resource('agent/visites', VisiteController::class)
        ->names([
            'index'   => 'agent.visites.index',
            'create'  => 'agent.visites.create',
            'store'   => 'agent.visites.store',
            'show'    => 'agent.visites.show',
            'edit'    => 'agent.visites.edit',
            'update'  => 'agent.visites.update',
            'destroy' => 'agent.visites.destroy',
        ]);

    Route::resource('agent/transactions', TransactionController::class)
        ->names([
            'index'   => 'agent.transactions.index',
            'create'  => 'agent.transactions.create',
            'store'   => 'agent.transactions.store',
            'show'    => 'agent.transactions.show',
            'edit'    => 'agent.transactions.edit',
            'update'  => 'agent.transactions.update',
            'destroy' => 'agent.transactions.destroy',
        ]);
        Route::get('/agent/transactions/{transaction}/contrat', [\App\Http\Controllers\ContratController::class, 'show'])->name('agent.contrats.show');
Route::put('/agent/transactions/{transaction}/contrat', [\App\Http\Controllers\ContratController::class, 'update'])->name('agent.contrats.update');
Route::get('/agent/transactions/{transaction}/contrat/download', [\App\Http\Controllers\ContratController::class, 'download'])->name('agent.contrats.download');
        // Disponibilités (créneaux de visite) par bien
Route::get('agent/biens/{bien}/disponibilites',
    [\App\Http\Controllers\Agent\DisponibiliteController::class, 'index'])
    ->name('agent.biens.disponibilites.index');
Route::post('agent/biens/{bien}/disponibilites',
    [\App\Http\Controllers\Agent\DisponibiliteController::class, 'store'])
    ->name('agent.biens.disponibilites.store');
Route::delete('agent/biens/{bien}/disponibilites/{disponibilite}',
    [\App\Http\Controllers\Agent\DisponibiliteController::class, 'destroy'])
    ->name('agent.biens.disponibilites.destroy');

    Route::get('/agent/demandes', [\App\Http\Controllers\Agent\DemandeController::class, 'index'])->name('agent.demandes.index');
Route::get('/agent/demandes/{demande}', [\App\Http\Controllers\Agent\DemandeController::class, 'show'])->name('agent.demandes.show');
Route::post('/agent/demandes/{demande}/messages', [\App\Http\Controllers\Agent\DemandeController::class, 'reply'])->name('agent.demandes.reply');
Route::post('/agent/demandes/{demande}/cloturer', [\App\Http\Controllers\Agent\DemandeController::class, 'cloturer'])->name('agent.demandes.cloturer');
});

// ============================================================
// CLIENT
// ============================================================


Route::middleware(['auth', 'role:client'])->group(function () {
    Route::get('/client/dashboard', [ClientDashboardController::class, 'index'])
        ->name('client.dashboard');

    Route::get('/client/biens',         [BienController::class, 'index'])->name('client.biens.index');
    Route::get('/client/biens/{bien}',  [BienController::class, 'show'])->name('client.biens.show');

    Route::get('/client/visites',             [\App\Http\Controllers\Client\VisiteClientController::class, 'index'])  ->name('client.visites.index');
    Route::get('/client/visites/creneaux',    [\App\Http\Controllers\Client\VisiteClientController::class, 'creneaux'])->name('client.visites.creneaux');
    Route::post('/client/visites',            [\App\Http\Controllers\Client\VisiteClientController::class, 'store'])  ->name('client.visites.store');
    Route::delete('/client/visites/{visite}', [\App\Http\Controllers\Client\VisiteClientController::class, 'destroy'])->name('client.visites.destroy');

    Route::get('/client/profil', [ClientController::class, 'show'])->name('client.profil');
    Route::post('/client/biens/{bien}/demande', [\App\Http\Controllers\Client\DemandeController::class, 'store'])->name('client.demandes.store');
Route::get('/client/demandes', [\App\Http\Controllers\Client\DemandeController::class, 'index'])->name('client.demandes.index');
Route::get('/client/demandes/{demande}', [\App\Http\Controllers\Client\DemandeController::class, 'show'])->name('client.demandes.show');
Route::post('/client/demandes/{demande}/messages', [\App\Http\Controllers\Client\DemandeController::class, 'reply'])->name('client.demandes.reply');
Route::post('/client/demandes/{demande}/valider', [\App\Http\Controllers\Client\DemandeController::class, 'valider'])->name('client.demandes.valider');
Route::get('/client/contrats/{contrat}/download', [\App\Http\Controllers\ContratController::class, 'downloadForClient'])->name('client.contrats.download');
});

require __DIR__.'/auth.php';
