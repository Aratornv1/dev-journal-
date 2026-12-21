<?php

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

/**
 * One article for every reason a reader must not see it.
 *
 * @return array<string, Article>
 */
function hiddenArticles(): array
{
    return [
        'draft' => Article::factory()->create(),
        'archived' => Article::factory()->archived()->create(),
        'deleted' => tap(Article::factory()->published()->create())->delete(),
        'scheduled' => Article::factory()->published()->create(['published_at' => now()->addDay()]),
    ];
}

test('the home page shows the three newest published articles', function () {
    $newest = Article::factory()->published()->create(['published_at' => now()->subHour()]);
    Article::factory()->published()->count(3)->create(['published_at' => now()->subWeek()]);
    hiddenArticles();

    $this->get('/')->assertInertia(fn (Assert $page) => $page
        ->component('site/Home')
        ->has('articles', 3)
        ->where('articles.0.slug', $newest->slug));
});

test('the list has six articles per page and only published ones', function () {
    Article::factory()->published()->count(8)->create();
    hiddenArticles();

    $this->get('/articles')->assertInertia(fn (Assert $page) => $page
        ->component('site/Articles')->has('articles.data', 6)->where('articles.total', 8)->where('articles.last_page', 2));
    $this->get('/articles?page=2')->assertInertia(fn (Assert $page) => $page->has('articles.data', 2));
});

test('a published article opens by its slug', function () {
    $article = Article::factory()->published()->create(['slug' => 'hello', 'body' => "First line\nSecond line"]);

    $this->get('/articles/hello')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('site/Article')
        ->where('article.name', $article->name)
        ->where('article.html', "<p>First line<br />\nSecond line</p>\n")
        ->where('article.readingMinutes', 1));
});

test('an article a reader must not see is not found', function (string $reason) {
    $article = hiddenArticles()[$reason];

    $this->get("/articles/{$article->slug}")->assertNotFound();
})->with(['draft', 'archived', 'deleted', 'scheduled']);

test('an unknown slug is not found', function () {
    $this->get('/articles/nothing-here')->assertNotFound();
});
