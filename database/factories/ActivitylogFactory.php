<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Project;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Activitylog>
 */
class ActivitylogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory(),
            'action' => fake()->randomElement(['create', 'update', 'delete']),
            'model_type' => 'App\\Models\\Project',
            'model_id' => Project::inRandomOrder()->first()->id ?? Project::factory(),
            'description' => fake()->sentence(),
            'changes' => json_encode(['field' => 'old_value → new_value']),
        ];
    }
}
