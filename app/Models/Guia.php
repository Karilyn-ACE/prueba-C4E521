<?php

namespace App\Models;

use Database\Factories\GuiaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Navegabilidad: Guia NO tiene salidas() (la flecha va de Salida a Guia).
 */
#[Fillable(['nombre', 'telefono'])]
class Guia extends Model
{
    /** @use HasFactory<GuiaFactory> */
    use HasFactory;
}
