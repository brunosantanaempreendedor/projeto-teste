<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientRequest;
use App\Models\Client;
use Illuminate\Support\Facades\Log;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::latest()->paginate(10);
        return view('app.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('app.clients.create');
    }

    public function store(ClientRequest $request)
    {
        try {
            Client::create($request->validated());
            return redirect()->route('clients.index')->with('success', 'Cliente cadastrado com sucesso.');
        } catch (\Throwable $e) {
            Log::error('Erro ao cadastrar cliente', ['error' => $e->getMessage()]);
            return back()->withInput()->with('danger', 'Não foi possível cadastrar o cliente.');
        }
    }

    public function edit(Client $client)
    {
        return view('app.clients.edit', compact('client'));
    }

    public function update(ClientRequest $request, Client $client)
    {
        try {
            $client->update($request->validated());
            return redirect()->route('clients.index')->with('success', 'Cliente atualizado com sucesso.');
        } catch (\Throwable $e) {
            Log::error('Erro ao atualizar cliente', ['error' => $e->getMessage()]);
            return back()->withInput()->with('danger', 'Não foi possível atualizar o cliente.');
        }
    }

    public function destroy(Client $client)
    {
        if ($client->sales()->exists()) {
            return back()->with('warning', 'Cliente vinculado a vendas e não pode ser excluído.');
        }

        try {
            $client->delete();
            return back()->with('success', 'Cliente excluído com sucesso.');
        } catch (\Throwable $e) {
            Log::error('Erro ao excluir cliente', ['error' => $e->getMessage()]);
            return back()->with('danger', 'Não foi possível excluir o cliente.');
        }
    }
}
