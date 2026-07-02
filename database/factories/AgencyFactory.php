<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Agency>
 */
class AgencyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre_persona' => $this->faker->name(),
            'codigo' => fake()->bothify('AGENCY-###'),
            'direccion' => $this->faker->address(),
            'nombre' => $this->faker->company(),
        ];
    }
}
