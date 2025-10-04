<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Entreprise;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        // Paginate et eager loading pour l'entreprise liée
        $clients = Client::with('entreprise')->paginate(10);
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        $entreprises = Entreprise::all();
        return view('clients.create', compact('entreprises'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'email' => 'nullable|email',
            'telephone' => 'nullable|string',
            'entreprise_id' => 'required|exists:entreprises,id',
        ]);

        Client::create($request->all());

        return redirect()->route('clients.index')->with('success', 'Client créé avec succès.');
    }

    public function edit(Client $client)
    {
        $entreprises = Entreprise::all();
        return view('clients.edit', compact('client', 'entreprises'));
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'nom' => 'required',
            'email' => 'nullable|email',
            'telephone' => 'nullable|string',
            'entreprise_id' => 'required|exists:entreprises,id',
        ]);

        $client->update($request->all());

        return redirect()->route('clients.index')->with('success', 'Client mis à jour.');
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Client supprimé.');
    }
}
