<?php

namespace App\Models;

use Database\Factories\SalidaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Navegabilidad: Salida NO tiene reservas() (la flecha va de Reserva a Salida).
 */
#[Fillable(['tour_id', 'guia_id', 'fecha', 'cupos_disponibles'])]
class Salida extends Model
{
    /** @use HasFactory<SalidaFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'fecha' => 'datetime',
            'cupos_disponibles' => 'integer',
        ];
    }

    /** Salida 0..* — 1 Tour (lado de la parte en la composición). */
    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    /** Salida → 0..1 Guia (unidireccional, guia_id puede ser null). */
    public function guia(): BelongsTo
    {
        return $this->belongsTo(Guia::class);
    }
}
