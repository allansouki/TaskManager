<?php

namespace App\Models;
use App\Helpers\DataHelpers;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

use Carbon\Carbon;  // Importa a classe Carbon para manipulação de datas em PHP


class Project extends Model
{
    use HasFactory;

    protected $fillable = ['nome', 'orcamento', 'data_inicio', 'data_final','client_id'];


/**
  *    * Mapeia o atributo data_contratacao para o formato brasileiro (d/m/Y)
     */
        protected function dataInicio(): Attribute
        {
            return DataHelpers::converteParaDataBR();

        }
/**
  *    * Mapeia o atributo data final para o formato brasileiro (d/m/Y)
     */
        protected function dataFinal(): Attribute
        {
            return DataHelpers::converteParaDataBR();

        }


/**
     * Define um accessor para o atributo orcamento
     *
     */

        public function orcamento(): Attribute
            {
                return Attribute::make(
                    // Banco (Y-m-d) -> Tela (d/m/Y)
                    get: fn (?string $value) => number_format($value, 2, ',', '.'),
                );
            }

    /**
     * Um projeto pertence a um cliente
     *
     * @return BelongsTo
     */
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id', 'id');
    }

    /**
     * Um projeto pertence a muitos funcionários
     *
     * @return BelongsToMany
     */
    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'employee_project', 'project_id', 'employee_id');
    }

/**
 * Cria um novo projeto e associa funcionários a ele
*/
    static function criarComFuncionario(array $projeto, array $funcionarios): bool
    {

         try {
            \DB::beginTransaction();

            $novoProjeto = self::create($projeto);
            $novoProjeto->employees()->sync($funcionarios);

            \DB::commit();
            return true;
        } catch (\Throwable $th) {
            \DB::rollBack();
            throw $th;
        }
        return true;
    }

    /**
 * Cria um novo projeto e associa funcionários a ele
*/
    public function atualizaComFuncionario(array $projeto, array $funcionarios): bool
    {

         try {
            \DB::beginTransaction();

            $this->update($projeto);
            $this->employees()->sync($funcionarios);

            \DB::commit();
            return true;
        } catch (\Throwable $th) {
            \DB::rollBack();
            throw $th;
        }
        return true;
    }



}
