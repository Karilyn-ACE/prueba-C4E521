<?php

namespace Database\Factories;

use App\Models\Cliente;
use App\Models\Reserva;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reserva>
 */
class ReservaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'cliente_id' => Cliente::factory(),
            'fecha' => fake()->dateTimeBetween('-1 month', 'now'),
            'total' => fake()->randomFloat(2, 200, 20000),
        ];
    }
}
