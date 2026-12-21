<?php

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->article = Article::factory()->published()->create();
    $this->url = "/articles/{$this->article->slug}/comments";
});

test('a comment waits for approval before readers see it', function () {
    $this->post($this->url, ['author_name' => 'Olena', 'body' => 'Great text', 'approved_at' => now()])->assertSessionHasNoErrors();

    expect(Comment::query()->sole()->approved_at)->toBeNull();
    $this->get("/articles/{$this->article->slug}")->assertInertia(fn (Assert $page) => $page->has('comments', 0));

    $this->actingAs(User::factory()->admin()->create())->patch('/admin/comments/'.Comment::query()->sole()->id);
    $this->get("/articles/{$this->article->slug}")->assertInertia(fn (Assert $page) => $page->has('comments', 1)->where('comments.0.authorName', 'Olena'));
});

test('a robot that fills the hidden field is ignored', function () {
    $this->post($this->url, ['author_name' => 'Bot', 'body' => 'Buy now', 'website' => 'https://spam.example'])->assertSessionHasNoErrors();

    expect(Comment::query()->count())->toBe(0);
});

test('empty and too long comments are refused', function (array $data, string $field) {
    $this->post($this->url, [...['author_name' => 'A', 'body' => 'Text'], ...$data])->assertSessionHasErrors($field);
})->with([
    'no name' => [['author_name' => ''], 'author_name'],
    'no text' => [['body' => ''], 'body'],
    'long text' => [['body' => str_repeat('a', 2001)], 'body'],
]);

test('nobody comments on a draft', function () {
    $draft = Article::factory()->create();

    $this->post("/articles/{$draft->slug}/comments", ['author_name' => 'A', 'body' => 'Text'])->assertNotFound();
});

test('one visitor cannot send many comments at once', function () {
    foreach (range(1, 5) as $number) {
        $this->post($this->url, ['author_name' => 'A', 'body' => "Text {$number}"]);
    }

    $this->post($this->url, ['author_name' => 'A', 'body' => 'One more'])->assertTooManyRequests();
});

test('only admins moderate comments', function () {
    $comment = Comment::factory()->create();
    $this->actingAs(User::factory()->create());

    $this->get('/admin/comments')->assertForbidden();
    $this->patch("/admin/comments/{$comment->id}")->assertForbidden();
    $this->delete("/admin/comments/{$comment->id}")->assertForbidden();
});

test('the admin sees waiting comments first, also for a deleted article', function () {
    Comment::factory()->approved()->create();
    $waiting = Comment::factory()->create();
    $waiting->article?->delete();

    $this->actingAs(User::factory()->admin()->create())->get('/admin/comments')->assertInertia(fn (Assert $page) => $page
        ->where('waiting', 1)->where('comments.data.0.id', $waiting->id)->where('comments.data.0.article', $waiting->article?->name));

    $this->delete("/admin/comments/{$waiting->id}");
    expect(Comment::query()->count())->toBe(1);
});
