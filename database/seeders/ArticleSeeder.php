<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()->where('is_admin', true)->first() ?? User::factory()->create();
        $articles = Article::factory()->for($author, 'author');

        $articles->published()->count(8)->create();
        $articles->count(3)->create();
        $articles->archived()->count(2)->create();
        $articles->published()->count(2)->create(['deleted_at' => now()]);
    }
}
