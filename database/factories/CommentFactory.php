<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'article_id' => Article::factory()->published(),
            'author_name' => fake()->firstName(),
            'body' => fake()->sentence(),
            'approved_at' => null,
        ];
    }

    public function approved(): static
    {
        return $this->state(['approved_at' => now()]);
    }
}
