<?php

namespace App\Exceptions;

use App\Models\Salida;
use RuntimeException;

/**
 * Se lanza cuando una salida no tiene cupos suficientes para una reserva.
 */
class CuposInsuficientesException extends RuntimeException
{
    public function __construct(
        public readonly Salida $salida,
        public readonly int $solicitados,
    ) {
        parent::__construct(sprintf(
            'La salida %d solo tiene %d cupos disponibles y se solicitaron %d.',
            $salida->id,
            $salida->cupos_disponibles,
            $solicitados,
        ));
    }
}
