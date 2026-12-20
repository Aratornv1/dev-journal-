<?php

namespace Database\Factories;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = Str::ucfirst(implode(' ', (array) fake()->unique()->words(4)));

        return [
            'user_id' => User::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->sentence(),
            'body' => fake()->paragraph(8)."\n\n".fake()->paragraph(8),
            'locale' => 'en',
            'status' => ArticleStatus::Draft,
            'published_at' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(['status' => ArticleStatus::Published, 'published_at' => now()->subDay()]);
    }

    public function archived(): static
    {
        return $this->state(['status' => ArticleStatus::Archived, 'published_at' => now()->subMonth()]);
    }
}
