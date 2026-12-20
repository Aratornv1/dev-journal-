<?php

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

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
