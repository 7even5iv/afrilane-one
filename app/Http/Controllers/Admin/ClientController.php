<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::latest()->get();
        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.form');
    }

    public function store(Request $request)
    {
        $request->validate(['nom_entreprise' => 'required', 'telephone' => 'required']);
        Client::create($request->all());
        return redirect()->route('admin.clients.index')->with('success', 'Client ajouté !');
    }

    public function edit($id)
    {
        $client = Client::findOrFail($id);
        return view('admin.clients.form', compact('client'));
    }

    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);
        $client->update($request->all());
        return redirect()->route('admin.clients.index')->with('success', 'Client modifié !');
    }

    public function destroy($id)
    {
        Client::destroy($id);
        return redirect()->route('admin.clients.index')->with('success', 'Client supprimé.');
    }
}