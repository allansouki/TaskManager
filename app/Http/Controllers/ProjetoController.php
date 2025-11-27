<?php

namespace App\Http\Controllers;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\View\View;
use Illuminate\View\Factory;
use App\Http\Requests\ProjetoRequest;
use App\Models\Client;
use App\Models\Employee;
class ProjetoController extends Controller
{
    /**
     * Mostra a lista de projetos.
     */
    public function index()
    {
        $projetos = Project::with('client')->paginate(15);

       return view('projetos.index' , compact('projetos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create():View|Factory
    {

        $clientes = Client::all();
        $funcionarios = Employee::ativo()->get();
        return view('projetos.create' , compact('clientes','funcionarios'));
    }

    /**
     * Cria um novo projeto no banco.
     */
    public function store(ProjetoRequest $request): Redirector|RedirectResponse
    {
          $estaCriado = Project::criarComFuncionario(
               $request->except('funcionarios'),
               $request->funcionarios
             );

            if ($estaCriado) {
                return redirect()
                ->route('projetos.index')
                ->with('mensagem', 'Projeto cadastrado com sucesso!');
    }
        return redirect()
            ->back()
            ->withInput()
            ->withErrors(['erro' => 'Não foi possível cadastrar o projeto.']);
    }

    /**
     * Mostra os detalhes de um projeto.
     */
    public function show(Project $projeto)
    {

        return view('projetos.show', compact('projeto'));
    }

    /**
     * mostra o formulario de edicao de um projeto.
     */
    public function edit(Project $projeto): View|Factory
    {
        $clientes = Client::all();
        $funcionarios = Employee::ativo()->get();

        return view('projetos.edit', compact('projeto', 'clientes','funcionarios'));
    }

    /**
     * Atualiza o projeto no banco.
     */
    public function update(ProjetoRequest $request, Project $projeto): Redirector|RedirectResponse
    {
        //
          $starAtualizado = atualizaComFuncionario(
                $request->except('funcionarios'),
                $request->funcionarios
          );

            if ($starAtualizado) {
                return redirect()
                ->route('projetos.index')
                ->with('mensagem', 'Projeto atualizado com sucesso!');
            }
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['erro' => 'Não foi possível atualizar o projeto.']);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $projeto): Redirector|RedirectResponse
    {
         $projeto->delete();

         return redirect()
         ->route('projetos.index')
         ->with('mensagem', 'Projeto excluído com sucesso!');
    }
}
