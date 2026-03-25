<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Q12 - index() : retourne tous les clients via Eloquent
     */
    public function index()
    {
        $clients = Client::all();
        return view('clients.index', compact('clients'));
    }

    /**
     * Q14 - store() : enregistre un nouveau client
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom'          => 'required|string|max:255',
            'telephone'    => 'required|string|max:20',
            'adresse'      => 'required|string|max:255',
            'ville'        => 'required|string|max:100',
            'code_postale' => 'required|string|max:10',
            'pays'         => 'required|string|max:100',
        ]);

        Client::create($request->all());

        return redirect()->route('clients.index');
    }

    /**
     * Q15 - destroy() : supprime le client et ses commandes associées (cascade)
     */
    public function destroy($id)
    {
        $client = Client::findOrFail($id);
        $client->delete();
        return redirect()->route('clients.index');
    }

    // Afficher le formulaire de modification
    public function edit($id)
    {
        $client = Client::findOrFail($id);
        return view('clients.edit', compact('client'));
    }

    // Enregistrer la modification
    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);
        $request->validate([
            'nom'          => 'required|string|max:255',
            'telephone'    => 'required|string|max:20',
            'adresse'      => 'required|string|max:255',
            'ville'        => 'required|string|max:100',
            'code_postale' => 'required|string|max:10',
            'pays'         => 'required|string|max:100',
        ]);
        $client->update($request->all());
        return redirect()->route('clients.index');
    }
}
