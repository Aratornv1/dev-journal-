<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Project;
use Illuminate\Database\Seeder;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        Post::factory()->create([
            'title' => 'How a request travels through Laravel',
            'slug' => 'how-a-request-travels-through-laravel',
            'published_at' => now()->subDays(2),
        ]);
        Post::factory()->draft()->create([
            'title' => 'My first route, controller, and view',
            'slug' => 'my-first-route-controller-and-view',
        ]);
        Post::factory()->scheduled()->create([
            'title' => 'Why a draft post returns 404',
            'slug' => 'why-a-draft-post-returns-404',
        ]);

        Project::factory()->create([
            'title' => 'Dev Journal',
            'summary' => 'This site: a blog and a portfolio built with Laravel.',
            'sort_order' => 1,
        ]);
        Project::factory()->create([
            'title' => 'Learning notes',
            'summary' => 'Notes and examples collected while learning PHP.',
            'sort_order' => 2,
        ]);
    }
}
