<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Stage;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DealFactory extends Factory
{
    public function definition(): array
    {
        return [
            'customer_id' => Customer::inRandomOrder()->value('id') ?? Customer::factory(),
            'stage_id' => Stage::inRandomOrder()->value('id'),
            'assigned_to' => User::role('sales_person')->inRandomOrder()->value('id') ?? User::factory(),
            'title' => fake()->sentence(3),
            'value' => fake()->randomFloat(2, 100, 100000),
            'expected_close_date' => fake()->optional()->dateTimeBetween('now', '+6 months'),
            'status' => fake()->randomElement(['open', 'open', 'open', 'won', 'lost']),
        ];
    }
}
