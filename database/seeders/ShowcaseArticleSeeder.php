<?php

namespace Database\Seeders;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * One article that uses every block of the editor, for looking at the design while developing.
 */
class ShowcaseArticleSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()->where('is_admin', true)->first() ?? User::factory()->create();

        $article = Article::query()->withTrashed()->firstOrNew(['slug' => 'how-a-request-travels']);
        $article->author()->associate($author);
        $article->fill([
            'name' => 'How a request travels through Dev Journal',
            'description' => 'From the address bar to the page: nginx, PHP-FPM and Laravel, with a picture of each step.',
            'body' => (string) file_get_contents(__DIR__.'/showcase-article.md'),
            'locale' => 'en',
            'status' => ArticleStatus::Published,
            'published_at' => $article->published_at ?? now(),
        ])->save();
    }
}
