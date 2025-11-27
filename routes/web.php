<?php

use App\Http\Controllers\ClienteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\DemitirFuncionarioController;
use App\Http\Controllers\ProjetoController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded within the "web" middleware group which includes
| sessions, cookie encryption, and more. Go build something great!
|
*/

Route::view('/', 'index');



Route::get('clientes', [ClienteController::class, 'index'])->name('clients.index');
Route::get('clientes/create', [ClienteController::class, 'create'])->name('clients.create');
Route::post('clientes', [ClienteController::class, 'store'])->name('clients.store');
Route::get('clientes/{cliente}/edit', [ClienteController::class, 'edit'])->name('clients.edit');
Route::put('clientes/{cliente}', [ClienteController::class, 'update'])->name('clients.update');
Route::delete('clientes/{cliente}', [ClienteController::class, 'destroy'])->name('clients.destroy');


Route::resource('funcionarios', FuncionarioController::class)->except(['show']);


Route::patch('funcionarios/{funcionario}/demissao', DemitirFuncionarioController::class)->name('funcionarios.demitir');


Route::resource('projetos', ProjetoController::class);
