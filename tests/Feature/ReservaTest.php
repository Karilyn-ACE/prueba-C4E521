<?php

use App\Models\Cliente;
use App\Models\Salida;
use App\Models\Tour;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('registra una reserva con dos salidas y descuenta los cupos', function () {
    $cliente = Cliente::factory()->create();
    $salida1 = Salida::factory()
        ->for(Tour::factory()->state(['precio_por_persona' => 500]))
        ->create(['cupos_disponibles' => 10]);
    $salida2 = Salida::factory()
        ->for(Tour::factory()->state(['precio_por_persona' => 300]))
        ->create(['cupos_disponibles' => 5]);

    $respuesta = $this->postJson('/reservas', [
        'cliente_id' => $cliente->id,
        'items' => [
            ['salida_id' => $salida1->id, 'cantidad_personas' => 2],
            ['salida_id' => $salida2->id, 'cantidad_personas' => 3],
        ],
    ]);

    // Total esperado: 2 × 500 + 3 × 300 = 1900
    $respuesta->assertCreated()
        ->assertJsonPath('cliente_id', $cliente->id)
        ->assertJsonPath('total', '1900.00')
        ->assertJsonCount(2, 'items');

    $this->assertDatabaseCount('reservas', 1);
    $this->assertDatabaseHas('reservas', ['cliente_id' => $cliente->id, 'total' => 1900]);

    $this->assertDatabaseCount('item_reservas', 2);
    $this->assertDatabaseHas('item_reservas', [
        'salida_id' => $salida1->id, 'cantidad_personas' => 2, 'precio_unitario' => 500,
    ]);
    $this->assertDatabaseHas('item_reservas', [
        'salida_id' => $salida2->id, 'cantidad_personas' => 3, 'precio_unitario' => 300,
    ]);

    expect($salida1->fresh()->cupos_disponibles)->toBe(8)
        ->and($salida2->fresh()->cupos_disponibles)->toBe(2);
});

it('responde 422 y no guarda nada si la segunda salida no tiene cupos', function () {
    $cliente = Cliente::factory()->create();
    $salida1 = Salida::factory()->create(['cupos_disponibles' => 10]);
    $salida2 = Salida::factory()->create(['cupos_disponibles' => 1]);

    $respuesta = $this->postJson('/reservas', [
        'cliente_id' => $cliente->id,
        'items' => [
            ['salida_id' => $salida1->id, 'cantidad_personas' => 2],
            ['salida_id' => $salida2->id, 'cantidad_personas' => 3],
        ],
    ]);

    $respuesta->assertStatus(422)
        ->assertJsonStructure(['message']);

    $this->assertDatabaseCount('reservas', 0);
    $this->assertDatabaseCount('item_reservas', 0);

    expect($salida1->fresh()->cupos_disponibles)->toBe(10)
        ->and($salida2->fresh()->cupos_disponibles)->toBe(1);
});
