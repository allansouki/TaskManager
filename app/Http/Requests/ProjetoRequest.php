<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Classe responsável por validar os dados da requisição
 * ao cadastrar ou atualizar um Projeto.
 */
class ProjetoRequest extends FormRequest
{
    /**
     * Determina se o usuário está autorizado a fazer a requisição.
     * Aqui retorna true, permitindo qualquer usuário enviar.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepara os dados antes da validação.
     * Neste caso, formata o campo 'orcamento',
     * removendo pontos e substituindo vírgulas por pontos.
     * Exemplo: "1.234,56" → "1234.56"
     */
    protected function prepareForValidation()
    {
        $dados = $this->all();

        if (isset($dados['orcamento'])) {
            // Remove os pontos e troca vírgula por ponto no orçamento
            $dados['orcamento'] = str_replace(['.', ','], ['', '.'], $dados['orcamento']);
        }

        // Substitui os dados originais pelos normalizados
        $this->replace($dados);
    }

    /**
     * Regras de validação aplicadas aos campos do formulário.
     */
    public function rules(): array
    {
        return [
            'nome'        => ['required', 'string', 'min:2', 'max:100'],   // Nome obrigatório, entre 2 e 100 caracteres
            'orcamento'   => ['required', 'numeric', 'min:0'],             // Orçamento obrigatório, numérico e >= 0
            'data_inicio' => ['required', 'date_format:d/m/Y'],            // Data de início no formato dia/mês/ano
            'data_final'  => ['required', 'date_format:d/m/Y'],            // Data final no formato dia/mês/ano
            'client_id'   => ['required', 'exists:clients,id'],            // client_id deve existir na tabela clients (chave estrangeira)
        ];
    }
}
