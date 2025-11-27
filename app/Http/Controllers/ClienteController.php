<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClienteRequest;
use App\Models\Client;
use Illuminate\Contracts\View\View;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Exibe a lista de clientes com paginação e projetos relacionados.
     *
     * @return View|Factory
     */
    public function index()
    {
        $clientes = Client::paginate(2);
        $clientes->load('projects');

        return view('clientes.index', [
            'clientes' => $clientes
        ]);
    }

    /**
     * Mostra o formulário para cadastrar um novo cliente.
     *
     * @return View|Factory
     */
    public function create()
    {


        return view('clientes.create');
    }

    /**
     * Salva um novo cliente no banco de dados.
     *
     * @param  ClienteRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(ClienteRequest $request)
    {
        Client::create($request->all());

        return redirect()
            ->route('clients.index')
            ->with('mensagem', 'Cliente cadastrado com sucesso!');
    }

    /**
     * Exibe o formulário de edição para um cliente específico.
     *
     * @param  Client  $cliente
     * @return View|Factory
     */
    public function edit(Client $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    /**
     * Atualiza os dados de um cliente no banco de dados.
     *
     * @param  ClienteRequest  $request
     * @param  Client  $cliente
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(ClienteRequest $request, Client $cliente)
    {
        $cliente->update($request->all());

        return redirect()
            ->route('clients.index')
            ->with('mensagem', 'Cliente atualizado!');
    }

    /**
     * Remove um cliente do banco de dados.
     *
     * @param  Client  $cliente
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Client $cliente)
    {
        $cliente->delete();

        return redirect()
            ->route('clients.index')
            ->with('mensagem', 'Cliente deletado!');
    }
}
