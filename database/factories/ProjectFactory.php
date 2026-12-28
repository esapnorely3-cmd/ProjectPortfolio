<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'summary' => fake()->paragraph(),
            'technologies' => fake()->randomElements(
                ['Laravel', 'Vue', 'TypeScript', 'PostgreSQL', 'Tailwind CSS', 'Inertia'],
                fake()->numberBetween(2, 4),
            ),
            'project_url' => fake()->optional()->url(),
            'source_url' => fake()->optional()->url(),
        ];
    }
}
