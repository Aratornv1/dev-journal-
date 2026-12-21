<?php

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\ArticleStatusOption;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

test('every status of the code has a row in the table', function () {
    expect(ArticleStatusOption::query()->pluck('code')->sort()->values()->all())
        ->toBe(collect(ArticleStatus::cases())->map->value->sort()->values()->all());
});

test('the form gets its choices from the tables', function () {
    $this->actingAs(User::factory()->admin()->create())->get('/admin/articles/create')
        ->assertInertia(fn (Assert $page) => $page->has('statuses', 3)->has('locales', 2));
});

test('the database refuses a language that is not in the table', function () {
    Article::factory()->create(['locale' => 'de']);
})->throws(QueryException::class);

test('a status in use cannot be deleted', function () {
    Article::factory()->create();

    ArticleStatusOption::query()->findOrFail('draft')->delete();
})->throws(QueryException::class);

test('an author with articles cannot delete the account', function () {
    $article = Article::factory()->create();
    $article->delete();

    $this->actingAs($article->author)->delete('/settings/profile', ['password' => 'password'])
        ->assertSessionHasErrors('password');

    $this->assertAuthenticated();
    expect($article->author->fresh())->not->toBeNull();
    $this->assertSoftDeleted($article);
});

test('the database keeps articles from losing their author', function () {
    Article::factory()->create()->author->delete();
})->throws(QueryException::class);
