<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->sentence(3),
            'description' => fake()->text(200),
            'status' => fake()->randomElement(['upcoming', 'progress', 'closed']),
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory(),
        ];
    }
}
