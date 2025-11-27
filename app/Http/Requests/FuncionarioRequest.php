<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Classe responsável por validar os dados da requisição
 * ao cadastrar ou atualizar um Funcionário.
 */
class FuncionarioRequest extends FormRequest
{
    /**
     * Determina se o usuário está autorizado a fazer a requisição.
     * Neste caso, sempre retorna true (qualquer usuário pode enviar).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepara os dados antes da validação.
     * Remove pontos e traços do CPF e do CEP para garantir
     * que fiquem apenas os números.
     */
    protected function prepareForValidation()
    {
        $dados = $this->all();

        // Normaliza CPF (remove '.' e '-')
        if (isset($dados['cpf'])) {
            $dados['cpf'] = str_replace(['.', '-'], '', $dados['cpf']);
        }

        // Normaliza CEP (remove '.' e '-')
        if (isset($dados['cep'])) {
            $dados['cep'] = str_replace(['.', '-'], '', $dados['cep']);
        }

        // Substitui os dados originais pelos normalizados
        $this->replace($dados);
    }

    /**
     * Define as regras de validação que serão aplicadas
     * aos campos enviados na requisição.
     */
    public function rules(): array
    {
        return [
            'nome'             => ['required', 'min:2', 'max:100', 'string'],          // Nome obrigatório, entre 2 e 100 caracteres
            'cpf'              => ['required', 'size:11', 'string'],                  // CPF obrigatório, deve ter 11 dígitos
            'data_contratacao' => ['required', 'date_format:d/m/Y'],                  // Data obrigatória no formato dia/mês/ano
            'logradouro'       => ['required', 'min:2', 'max:255', 'string'],         // Logradouro obrigatório, até 255 caracteres
            'numero'           => ['required', 'max:20', 'string'],                   // Número obrigatório, até 20 caracteres
            'bairro'           => ['required', 'max:50', 'string'],                   // Bairro obrigatório
            'cidade'           => ['required', 'max:50', 'string'],                   // Cidade obrigatória
            'complemento'      => ['nullable', 'max:50', 'string'],                   // Complemento opcional
            'cep'              => ['required', 'size:8', 'string'],                   // CEP obrigatório, deve ter 8 dígitos
            'estado'           => ['required', 'size:2', 'string'],                   // Estado obrigatório, deve ter 2 caracteres (ex: SP)
        ];
    }
}
