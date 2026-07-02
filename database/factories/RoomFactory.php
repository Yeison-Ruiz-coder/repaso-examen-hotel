<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tipo' => $this->faker->randomElement(['individual', 'doble', 'suite']),
            'codigo' => $this->faker->bothify('RM-###'),
            'fecha_inicio' => $this->faker->date,
            'fecha_fin' => $this->faker->date,
            'hotel_id' => \App\Models\Hotel::factory(),
        ];
    }
}
