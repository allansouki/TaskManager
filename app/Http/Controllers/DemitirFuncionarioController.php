<?php

namespace App\Http\Controllers;
use App\Models\Employee;
use Illuminate\Http\Request;
use Carbon\Carbon;
class DemitirFuncionarioController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Employee $funcionario)
    {
         if($funcionario->data_demissao !== null){
          return redirect()
          ->route('funcionarios.index')
          ->withErrors('Funcionário já está demitido');
         }


       $funcionario->update([
        'data_demissao' => Carbon::now(),
       ]);


       return redirect()
        ->route('funcionarios.index')
        ->with('mensagem', 'Funcionário demitido sucesso!');
    }
}
