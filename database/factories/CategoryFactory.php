<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'iva' => $this->faker->randomFloat(2, 0, 100),
            'descripcion' => $this->faker->sentence(),
            'codigo' => $this->faker->bothify('CAT-###'),
        ];
    }
}
