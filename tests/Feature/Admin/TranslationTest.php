<?php

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['services.deepl.key' => 'test-key:fx']);
    Http::preventStrayRequests();
    $this->admin = User::factory()->admin()->create();
    $this->article = Article::factory()->published()->create(['locale' => 'uk', 'name' => 'Привіт', 'slug' => 'pryvit', 'description' => null, 'body' => BODY]);
});

const BODY = "## Заголовок\n\n- пункт з `кодом` і [посиланням](https://example.com/а)\n\n```php\n// коментар\n```\n| Назва | 1 |\n|---|---|";

// Answers like DeepL: every text comes back marked as translated
function fakeDeepL(): void
{
    Http::fake(['api-free.deepl.com/*' => fn (Request $request) => Http::response([
        'translations' => array_map(fn (string $text): array => ['text' => 'EN '.$text], $request->data()['text']),
    ])]);
}

test('a translation is a linked English draft that keeps code and addresses', function () {
    fakeDeepL();

    $this->actingAs($this->admin)->post("/admin/articles/{$this->article->id}/translation")->assertSessionHasNoErrors();

    $draft = $this->article->translation()->sole();
    expect($draft->locale)->toBe('en')->and($draft->status->value)->toBe('draft')->and($draft->name)->toBe('EN Привіт')
        ->and($draft->body)->toBe("## EN Заголовок\n\n- EN пункт з `кодом` і [посиланням](https://example.com/а)\n\n```php\n// коментар\n```\nEN | Назва | 1 |\n|---|---|")
        ->and($this->article->refresh()->name)->toBe('Привіт');
    Http::assertSent(fn (Request $request) => $request->hasHeader('Authorization', 'DeepL-Auth-Key test-key:fx')
        && $request->data()['ignore_tags'] === ['x']
        && in_array('пункт з <x>`кодом`</x> і [посиланням<x>](https://example.com/а)</x>', $request->data()['text'], true));
});

test('a second click opens the existing translation without a new request', function () {
    fakeDeepL();
    $this->actingAs($this->admin)->post("/admin/articles/{$this->article->id}/translation");
    $draft = $this->article->translation()->sole();

    $this->post("/admin/articles/{$this->article->id}/translation")->assertRedirect("/admin/articles/{$draft->id}/edit");
    expect(Article::query()->count())->toBe(2);
});

test('a missing key or an error of DeepL creates nothing', function (?string $key, int $status) {
    config(['services.deepl.key' => $key]);
    Http::fake(['*' => Http::response([], $status)]);

    $this->actingAs($this->admin)->post("/admin/articles/{$this->article->id}/translation")->assertRedirect();

    expect(Article::query()->count())->toBe(1);
})->with([[null, 200], ['bad', 403], ['test-key:fx', 456], ['test-key:fx', 500]]);

test('only an admin translates, and only Ukrainian articles', function () {
    $this->actingAs(User::factory()->create())->post("/admin/articles/{$this->article->id}/translation")->assertForbidden();

    $english = Article::factory()->create(['locale' => 'en']);
    $this->actingAs($this->admin)->post("/admin/articles/{$english->id}/translation")->assertStatus(422);
});

test('a list shows an article once, in the language of the visitor', function () {
    fakeDeepL();
    $this->actingAs($this->admin)->post("/admin/articles/{$this->article->id}/translation");
    $draft = $this->article->translation()->sole();

    // A draft does not hide the original
    $this->get('/articles')->assertInertia(fn (Assert $page) => $page->has('articles.data', 1)->where('articles.data.0.slug', 'pryvit'));

    $draft->update(['status' => 'published', 'published_at' => now()->subMinute()]);

    $this->get('/articles')->assertInertia(fn (Assert $page) => $page->has('articles.data', 1)->where('articles.data.0.slug', $draft->slug));
    $this->withCookie('locale', 'uk')->get('/articles')->assertInertia(fn (Assert $page) => $page->has('articles.data', 1)->where('articles.data.0.slug', 'pryvit'));
    $this->get('/articles/pryvit')->assertInertia(fn (Assert $page) => $page->where('article.translation.slug', $draft->slug));
});
