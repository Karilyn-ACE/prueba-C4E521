<?php

namespace Database\Factories;

use App\Models\Tour;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tour>
 */
class TourFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => 'Tour '.fake()->city(),
            'precio_por_persona' => fake()->randomFloat(2, 200, 3000),
            'duracion_horas' => fake()->numberBetween(1, 12),
        ];
    }
}
