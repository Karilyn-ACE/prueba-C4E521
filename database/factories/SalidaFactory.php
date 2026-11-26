<?php

namespace Database\Factories;

use App\Models\Guia;
use App\Models\Salida;
use App\Models\Tour;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Salida>
 */
class SalidaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tour_id' => Tour::factory(),
            'guia_id' => Guia::factory(),
            'fecha' => fake()->dateTimeBetween('+1 day', '+3 months'),
            'cupos_disponibles' => fake()->numberBetween(5, 30),
        ];
    }

    /**
     * Salida sin guía asignado (multiplicidad 0..1).
     */
    public function sinGuia(): static
    {
        return $this->state(fn (array $attributes) => [
            'guia_id' => null,
        ]);
    }
}
