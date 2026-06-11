<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Affiche la page de connexion.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Traite la connexion.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Authentification
        $request->authenticate();

        // Régénération de la session
        $request->session()->regenerate();

        // Utilisateur connecté
        $user = Auth::user();

        // Redirection selon le rôle
        switch ($user->role) {

            case 'admin':
                return redirect()->route('admin.dashboard');

            case 'agent':
                return redirect()->route('agent.dashboard');

            case 'client':
                return redirect()->route('client.dashboard');

            default:
                Auth::logout();

                return redirect('/login')
                    ->withErrors([
                        'email' => 'Rôle utilisateur invalide.',
                    ]);
        }
    }

    /**
     * Déconnexion.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}