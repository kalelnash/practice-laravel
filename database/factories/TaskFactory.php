<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    // The default fake values for one Task
    public function definition(): array
    {
        return [
            'title'       => fake()->sentence(3),
            'description' => fake()->optional()->paragraph(),
            'is_done'     => fake()->boolean(30),
        ];
    }
}