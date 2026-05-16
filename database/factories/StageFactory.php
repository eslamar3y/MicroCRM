<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->word(),
            'order' => fake()->numberBetween(1, 10),
            'color' => fake()->hexColor(),
        ];
    }
}
