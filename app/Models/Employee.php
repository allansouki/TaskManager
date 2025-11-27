<?php

namespace App\Models;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Builder;
class Employee extends Model

{
    use HasFactory;

    //protected $fillable = ['nome', 'cpf', 'data_contratacao', 'data_demissao'];

    protected $guarded = ['id', 'created_at', 'updated_at'];

 /**
  *    * Mapeia o atributo data_contratacao para o formato brasileiro (d/m/Y)
     */
protected function dataContratacao(): Attribute
{
    return Attribute::make(
        // quando lê do banco (Y-m-d → d/m/Y)
        get: fn (?string $value) => $value
            ? Carbon::createFromFormat('Y-m-d', $value)->format('d/m/Y')
            : null,

        // quando salva no banco (d/m/Y → Y-m-d)
        set: fn (?string $value) => $value
            ? Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d')
            : null,
    );}

    /**
     * Mapeia o relacionamento com o endereço
     * Um funcionário tem um endereço
     *
     * @return HasOne
     */
    public function address()
    {
        return $this->hasOne(Address::class);
    }

    /**
     * Um funcionário pertence a muitos projetos
     *
     * @return BelongsToMany
     */
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'employee_project', 'employee_id', 'project_id');
    }
 /**
     * escopo para filtrar funcionários ativos (sem data de demissão)

     */

    public function scopeAtivo(Builder $query): Builder
    {
        return $query->whereNull('data_demissao');
    }



   static function criar(array $funcionario, array $endereco):bool
   {
    try {

        DB::beginTransaction();
         $novoFuncionario =  Employee::create($funcionario);
         $novoFuncionario->address()->create($endereco);

        DB::commit();
        } catch (\Throwable $th) {


        DB::rollBack();
       Log::error('Erro ao criar funcionário', [
            'mensagem' => $th->getMessage(),
            'arquivo'  => $th->getFile(),
            'linha'    => $th->getLine(),
        ]);
         return false;
    }
        return true;

   }




    public function atualizar(array $funcionario, array $endereco):bool
    {
        try {

            DB::beginTransaction();

            $this->update($funcionario);
            $this->address()->update($endereco);

            DB::commit();
            } catch (\Throwable $th) {
            DB::rollBack();

            return false;
        }
            return true;

    }

/**
     * Apaga o funcionário e o endereço
     *
     * @return BelongsToMany
     */

    public function apagar():bool
    {
        try {

            DB::beginTransaction();

            $this->address()->delete();
            $this->delete();

            DB::commit();
            } catch (\Throwable $th) {
            DB::rollBack();

            return false;
        }
            return true;


}

}
