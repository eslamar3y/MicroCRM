<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'created_by' => User::role(['admin', 'sales_manager'])->inRandomOrder()->value('id') ?? User::factory(),
            'assigned_to' => User::role('sales_person')->inRandomOrder()->value('id'),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'company' => fake()->company(),
            'status' => fake()->randomElement(['active', 'inactive']),
        ];
    }
}
