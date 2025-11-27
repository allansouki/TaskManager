<?php

namespace App\Http\Controllers;
use App\Http\Requests\FuncionarioRequest;
use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
class FuncionarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()

    {

      $funcionarios = Employee::paginate(10);


        return view('funcionarios.index' , compact('funcionarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('funcionarios.create');
    }

    /**
     * Cria uma novo funcionário  e endereço no banco.
     */
    public function store(FuncionarioRequest $request)

{
    //return var_dump($request->all());
    $resultCriar = Employee::criar(
        $request->only(['nome','cpf','data_contratacao',]),
        $request->only(['logradouro','numero','bairro','cidade','complemento','estado','cep',])
    );

    if (!$resultCriar) {
        return redirect()
            ->back()
            ->withInput()
            ->withErrors('Erro ao cadastrar funcionário');
    }

    return redirect()
        ->route('funcionarios.index')
        ->with('mensagem', 'Cadastrado funcionário com sucesso!');
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $funcionario)
    {


        return view('funcionarios.edit', compact('funcionario'));
    }


    /**
     *Atualiza um  funcionário  e endereço no banco.
     */
    public function update(FuncionarioRequest $request, Employee $funcionario)

{

        if($funcionario->data_demissao !== null){
                return redirect()
                ->route('funcionarios.index')
                ->withErrors('Não é possível editar um funcionário demitido');
                }

    $result = $funcionario->atualizar(
        $request->only(['nome','cpf','data_contratacao',]),
        $request->only(['logradouro','numero','bairro','cidade','complemento','estado','cep']));

    if (!$result) {
        return redirect()
            ->back()
            ->withErrors('Erro ao atualizar funcionário');
    }

    return redirect()
        ->route('funcionarios.index')
        ->with('mensagem', 'Atualizado com sucesso!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $funcionario)
    {
       $resultDestroy = $funcionario->apagar();
         if (!$resultDestroy) {
          return redirect()
                ->back()
                ->withErrors('Erro ao apagar funcionário');
    }

    return redirect()
        ->route('funcionarios.index')
        ->with('mensagem', 'Funcionario deletado com sucesso!');
}

}

