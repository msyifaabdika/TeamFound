<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'creator_id' => User::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'category' => fake()->randomElement([
                'Technology',
                'Design',
                'Business',
                'Education',
            ]),
            'project_type' => fake()->randomElement([
                'Individual',
                'Team',
            ]),
            'deadline' => fake()->optional()->dateTimeBetween('now', '+3 months'),
            'status' => fake()->randomElement([
                'open',
                'in_progress',
                'completed',
            ]),
        ];
    }
}
