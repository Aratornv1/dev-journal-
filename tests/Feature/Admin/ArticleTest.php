<?php

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

function admin(): User
{
    return User::factory()->admin()->create();
}

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function articleData(array $overrides = []): array
{
    return [
        'name' => 'My first article',
        'slug' => '',
        'description' => 'Short text',
        'body' => 'Body of the article',
        'locale' => 'en',
        'status' => 'draft',
        'published_at' => '',
        ...$overrides,
    ];
}

test('guests are sent to the login page', function () {
    $this->get('/admin')->assertRedirect('/login');
});

test('a user without admin rights gets 403', function () {
    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    $this->post('/admin/articles', articleData())->assertForbidden();
});

test('the list shows ten articles per page and filters by status', function () {
    Article::factory()->published()->count(11)->create();
    Article::factory()->create();

    $this->actingAs(admin())->get('/admin')
        ->assertInertia(fn (Assert $page) => $page->component('admin/Articles')->has('articles.data', 10)->where('articles.total', 12));
    $this->get('/admin?status=draft')
        ->assertInertia(fn (Assert $page) => $page->has('articles.data', 1)->where('filter', 'draft'));
});

test('an admin creates an article with a slug made from the name', function () {
    $this->actingAs(admin())->post('/admin/articles', articleData())->assertSessionHasNoErrors();

    $article = Article::query()->sole();
    expect($article->slug)->toBe('my-first-article')
        ->and($article->status)->toBe(ArticleStatus::Draft)
        ->and($article->published_at)->toBeNull();
});

test('publishing without a date uses the current time', function () {
    $this->actingAs(admin())->post('/admin/articles', articleData(['status' => 'published']));

    expect(Article::query()->sole()->published_at)->not->toBeNull();
});

test('the name, body and a free slug are required', function () {
    Article::factory()->create(['slug' => 'taken'])->delete();

    $this->actingAs(admin())->post('/admin/articles', articleData(['name' => '', 'body' => '', 'slug' => 'taken']))
        ->assertSessionHasErrors(['name', 'body', 'slug']);
});

test('editing keeps the publication time in every status', function (string $status) {
    $article = Article::factory()->published()->create(['published_at' => '2026-12-01 10:20:30']);

    $this->actingAs(admin())->put("/admin/articles/{$article->id}", articleData([
        'slug' => $article->slug, 'status' => $status, 'published_at' => '2026-12-01T10:20',
    ]))->assertSessionHasNoErrors();

    expect($article->refresh()->published_at?->toDateTimeString())->toBe('2026-12-01 10:20:30')
        ->and($article->status->value)->toBe($status);
})->with(['draft', 'published', 'archived']);

test('a deleted article can be restored', function () {
    $article = Article::factory()->create();

    $this->actingAs(admin())->delete("/admin/articles/{$article->id}");
    $this->assertSoftDeleted($article);

    $this->patch("/admin/articles/{$article->id}/restore");
    $this->assertNotSoftDeleted($article);
});

test('reading time counts Cyrillic words', function () {
    $article = Article::factory()->make(['body' => str_repeat('слово ', 401)]);

    expect($article->readingMinutes())->toBe(3);
});

test('the command gives admin rights to a registered user', function () {
    $user = User::factory()->unverified()->create();

    $this->artisan('app:make-admin', ['email' => $user->email])->assertSuccessful();

    expect($user->refresh()->is_admin)->toBeTrue()->and($user->email_verified_at)->not->toBeNull();
});
