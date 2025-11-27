<?php

namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;

class DataHelpers
{
    /**
     * Converte de d/m/Y para Y-m-d (ISO 8601) para salvar no banco
     */
    public static function converteParaISO8601(?string $dataEntrada): ?string
    {
        return $dataEntrada
            ? Carbon::createFromFormat('d/m/Y', $dataEntrada)->format('Y-m-d')
            : null;
    }

    /**
     * Converte de Y-m-d para d/m/Y para exibir na tela
     */
    public static function dataFinal(?string $dataEntrada): ?string
    {
        return $dataEntrada
            ? Carbon::createFromFormat('Y-m-d', $dataEntrada)->format('d/m/Y')
            : null;
    }

    /**
     * Cria um mutator/getter pronto para usar no Model
     */
    public static function converteParaDataBR(): Attribute
    {
        return Attribute::make(
            // Banco (Y-m-d) -> Tela (d/m/Y)
            get: fn (?string $value) => self::dataFinal($value),

            // Tela (d/m/Y) -> Banco (Y-m-d)
            set: fn (?string $value) => self::converteParaISO8601($value),
        );
    }
}
