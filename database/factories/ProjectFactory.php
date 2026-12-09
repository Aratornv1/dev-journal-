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
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true),
            'summary' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'repo_url' => 'https://github.com/example/'.fake()->slug(2),
            'live_url' => null,
            'sort_order' => 0,
        ];
    }
}
