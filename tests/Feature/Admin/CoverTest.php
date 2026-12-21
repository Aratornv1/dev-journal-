<?php

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    // The same address as the real disk in config/filesystems.php
    Storage::fake('uploads', ['url' => '/uploads']);
    $this->actingAs(User::factory()->admin()->create());
});

/**
 * @return array<string, mixed>
 */
function withCover(Article $article, mixed $cover, bool $remove = false): array
{
    return [
        'name' => $article->name, 'slug' => $article->slug, 'description' => '', 'body' => $article->body,
        'locale' => 'en', 'status' => 'published', 'published_at' => '', 'cover' => $cover, 'remove_cover' => $remove,
    ];
}

test('a cover is stored with two smaller copies', function () {
    $article = Article::factory()->create();

    $this->put("/admin/articles/{$article->id}", withCover($article, UploadedFile::fake()->image('my photo.jpg', 2000, 1500)))
        ->assertSessionHasNoErrors();

    $media = $article->refresh()->getFirstMedia(Article::COVER);
    expect($media)->not->toBeNull()->and($media?->file_name)->not->toContain('my photo');
    Storage::disk('uploads')->assertExists($media->getPathRelativeToRoot('thumb'));
    Storage::disk('uploads')->assertExists($media->getPathRelativeToRoot('large'));
    expect(getimagesizefromstring((string) Storage::disk('uploads')->get($media->getPathRelativeToRoot('thumb'))))->toMatchArray([600, 338]);
});

test('the cover is shown in the list and on the article page', function () {
    $article = Article::factory()->published()->create();
    $this->put("/admin/articles/{$article->id}", withCover($article, UploadedFile::fake()->image('a.png', 800, 600)));

    $thumb = $article->refresh()->coverUrl('thumb');
    expect($thumb)->toStartWith('/uploads/');

    $this->get('/articles')->assertInertia(fn (Assert $page) => $page->where('articles.data.0.coverUrl', $thumb));
    $this->get("/articles/{$article->slug}")->assertInertia(fn (Assert $page) => $page->where('article.coverUrl', $article->coverUrl('large')));
    $this->get('/admin')->assertInertia(fn (Assert $page) => $page->where('articles.data.0.coverUrl', $thumb));
});

test('a new cover replaces the old one', function () {
    $article = Article::factory()->create();
    $this->put("/admin/articles/{$article->id}", withCover($article, UploadedFile::fake()->image('one.jpg', 800, 600)));
    $old = $article->refresh()->getFirstMedia(Article::COVER)?->getPathRelativeToRoot();

    $this->put("/admin/articles/{$article->id}", withCover($article, UploadedFile::fake()->image('two.jpg', 800, 600)));

    expect($article->refresh()->getMedia(Article::COVER))->toHaveCount(1);
    Storage::disk('uploads')->assertMissing((string) $old);
});

test('saving without a file keeps the cover, and it can be removed', function () {
    $article = Article::factory()->create();
    $this->put("/admin/articles/{$article->id}", withCover($article, UploadedFile::fake()->image('a.jpg', 800, 600)));

    $this->put("/admin/articles/{$article->id}", withCover($article, null));
    expect($article->refresh()->coverUrl('thumb'))->not->toBeNull();

    $this->put("/admin/articles/{$article->id}", withCover($article, null, remove: true));
    expect($article->refresh()->coverUrl('thumb'))->toBeNull();
});

test('soft deleting keeps the cover for restoring', function () {
    $article = Article::factory()->create();
    $this->put("/admin/articles/{$article->id}", withCover($article, UploadedFile::fake()->image('a.jpg', 800, 600)));

    $this->delete("/admin/articles/{$article->id}");

    expect($article->getMedia(Article::COVER))->toHaveCount(1);
});

test('a wrong file is refused', function (Closure $file) {
    $article = Article::factory()->create();

    $this->put("/admin/articles/{$article->id}", withCover($article, $file()))->assertSessionHasErrors('cover');

    expect($article->refresh()->getMedia(Article::COVER))->toHaveCount(0);
})->with([
    'not a picture' => fn () => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf'),
    'too big' => fn () => UploadedFile::fake()->image('a.jpg', 800, 600)->size(3000),
    'too many pixels' => fn () => UploadedFile::fake()->image('a.png', 7000, 10),
]);
