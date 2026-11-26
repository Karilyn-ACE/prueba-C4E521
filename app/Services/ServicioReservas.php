<?php

namespace App\Services;

use App\Exceptions\CuposInsuficientesException;
use App\Models\Reserva;
use App\Models\Salida;
use Illuminate\Support\Facades\DB;

class ServicioReservas
{
    /**
     * Registra una reserva para un cliente con una o varias salidas.
     *
     * @param  array<int, array{salida_id: int, cantidad_personas: int}>  $items
     *
     * @throws CuposInsuficientesException
     */
    public function reservar(int $clienteId, array $items): Reserva
    {
        // Todo ocurre en una transacción: si algo falla, no se guarda nada.
        return DB::transaction(function () use ($clienteId, $items) {
            // Juntamos las personas por salida por si una salida viene repetida.
            $personasPorSalida = [];
            foreach ($items as $item) {
                $id = (int) $item['salida_id'];
                $personasPorSalida[$id] = ($personasPorSalida[$id] ?? 0) + (int) $item['cantidad_personas'];
            }

            // Bloqueamos las salidas (ordenadas por id para evitar interbloqueos)
            // para que otra reserva simultánea no tome los mismos cupos.
            $salidas = Salida::with('tour')
                ->whereKey(array_keys($personasPorSalida))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Revisamos los cupos de todas las salidas antes de escribir nada.
            foreach ($personasPorSalida as $salidaId => $personas) {
                $salida = $salidas[$salidaId];
                if ($salida->cupos_disponibles < $personas) {
                    // La excepción revierte la transacción completa.
                    throw new CuposInsuficientesException($salida, $personas);
                }
            }

            // Creamos la reserva; el total se calcula después con los ítems.
            $reserva = Reserva::create([
                'cliente_id' => $clienteId,
                'fecha' => now()->toDateString(),
                'total' => 0,
            ]);

            $totalCentavos = 0;
            foreach ($personasPorSalida as $salidaId => $personas) {
                $salida = $salidas[$salidaId];

                // El precio unitario es el precio por persona vigente del tour.
                $precioUnitario = $salida->tour->precio_por_persona;

                // Creamos el ítem (registro de la clase asociación ItemReserva).
                $reserva->items()->create([
                    'salida_id' => $salida->id,
                    'cantidad_personas' => $personas,
                    'precio_unitario' => $precioUnitario,
                ]);

                // Descontamos los cupos de la salida.
                $salida->decrement('cupos_disponibles', $personas);

                // Sumamos en centavos para evitar errores de redondeo.
                $totalCentavos += $personas * (int) round($precioUnitario * 100);
            }

            // Guardamos el total: suma de cantidad × precio unitario.
            $reserva->update(['total' => $totalCentavos / 100]);

            return $reserva->load('items');
        });
    }
}
