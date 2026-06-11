<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $clients = Client::with(['agent','visites','transactions'])->latest()->paginate(15);
        } elseif ($user->role === 'agent') {
            $clients = Client::where('agent_id', $user->id)
                             ->with(['visites','transactions'])
                             ->latest()->paginate(15);
        } else {
            $clients = Client::where('user_id', $user->id)->get();
        }

        $view = $user->role === 'agent' ? 'agent.clients.index' : 'admin.clients.index';
        return view($view, compact('clients'));
    }

    public function create()
    {
        $user = auth()->user();
        $agents = User::where('role', 'agent')->get();

        if ($user->role === 'agent') {
            return view('agent.clients.create', compact('agents'));
        }
        return view('admin.clients.create', compact('agents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'        => 'required|string|max:255',
            'prenom'     => 'nullable|string|max:255',
            'email'      => 'required|email|unique:clients,email',
            'telephone'  => 'required|string|max:20',
            'adresse'    => 'nullable|string|max:255',
            'type_pref'  => 'nullable|string|max:255',
            'budget_min' => 'nullable|numeric',
            'budget_max' => 'nullable|numeric',
        ]);

        $user = auth()->user();

        Client::create([
            'nom'        => $request->nom,
            'prenom'     => $request->prenom,
            'email'      => $request->email,
            'telephone'  => $request->telephone,
            'adresse'    => $request->adresse,
            'type_pref'  => $request->type_pref,
            'budget_min' => $request->budget_min,
            'budget_max' => $request->budget_max,
            'agent_id'   => $user->role === 'admin' ? $request->agent_id : $user->id,
        ]);

        $route = $user->role === 'agent' ? 'agent.clients.index' : 'clients.index';
        return redirect()->route($route)->with('success', 'Client ajouté avec succès');
    }

    public function edit(Client $client)
    {
        $user = auth()->user();
        $agents = User::where('role', 'agent')->get();

        if ($user->role === 'agent' && $client->agent_id !== $user->id) {
            return redirect()->route('agent.clients.index')->with('error', 'Accès refusé');
        }

        $view = $user->role === 'agent' ? 'agent.clients.edit' : 'admin.clients.edit';
        return view($view, compact('client', 'agents'));
    }

    public function update(Request $request, Client $client)
    {
        $user = auth()->user();

        if ($user->role === 'agent' && $client->agent_id !== $user->id) {
            return redirect()->route('agent.clients.index')->with('error', 'Accès refusé');
        }

        $request->validate([
            'nom'        => 'required|string|max:255',
            'prenom'     => 'nullable|string|max:255',
            'email'      => 'required|email|unique:clients,email,'.$client->id,
            'telephone'  => 'required|string|max:20',
            'adresse'    => 'nullable|string|max:255',
            'type_pref'  => 'nullable|string|max:255',
            'budget_min' => 'nullable|numeric',
            'budget_max' => 'nullable|numeric',
        ]);

        $data = $request->only(['nom','prenom','email','telephone','adresse','type_pref','budget_min','budget_max']);
        if ($user->role === 'admin' && $request->agent_id) {
            $data['agent_id'] = $request->agent_id;
        }
        $client->update($data);

        $route = $user->role === 'agent' ? 'agent.clients.index' : 'clients.index';
        return redirect()->route($route)->with('success', 'Client mis à jour');
    }

    public function destroy(Client $client)
    {
        $user = auth()->user();

        if ($user->role === 'agent' && $client->agent_id !== $user->id) {
            return redirect()->route('agent.clients.index')->with('error', 'Accès refusé');
        }

        $client->delete();
        $route = $user->role === 'agent' ? 'agent.clients.index' : 'clients.index';
        return redirect()->route($route)->with('success', 'Client supprimé');
    }

    public function show(Client $client)
    {
        $user = auth()->user();
        $client->load(['visites.bien','transactions.bien']);

        if ($user->role === 'agent' && $client->agent_id !== $user->id) {
            return redirect()->route('agent.clients.index')->with('error', 'Accès refusé');
        }

        $view = $user->role === 'agent' ? 'agent.clients.show' : 'admin.clients.show';
        return view($view, compact('client'));
    }
}
