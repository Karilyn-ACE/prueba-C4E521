<?php

namespace App\Models;

use Database\Factories\ItemReservaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * Clase asociación entre Reserva y Salida.
 */
#[Fillable(['reserva_id', 'salida_id', 'cantidad_personas', 'precio_unitario'])]
class ItemReserva extends Pivot
{
    /** @use HasFactory<ItemReservaFactory> */
    use HasFactory;

    protected $table = 'item_reservas';

    /** La tabla tiene su propio id autoincremental. */
    public $incrementing = true;

    protected function casts(): array
    {
        return [
            'cantidad_personas' => 'integer',
            'precio_unitario' => 'decimal:2',
        ];
    }

    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class);
    }

    public function salida(): BelongsTo
    {
        return $this->belongsTo(Salida::class);
    }
}
