<?php

use App\Models\Post;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

function validPost(array $overrides = []): array
{
    return array_merge([
        'title' => 'My first post',
        'slug' => 'my-first-post',
        'excerpt' => 'Short summary',
        'body' => 'Some text',
        'published_at' => '',
    ], $overrides);
}

it('shows the dashboard with counts', function () {
    Post::factory()->create(['slug' => 'a']);
    Post::factory()->draft()->create(['slug' => 'b']);
    Post::factory()->scheduled()->create(['slug' => 'c']);

    $this->get('/admin')->assertOk()->assertSee('Published posts')->assertSee('Scheduled posts');
});

it('creates a post with valid data', function () {
    $this->post('/admin/posts', validPost())
        ->assertRedirect('/admin/posts')
        ->assertSessionHas('status', 'Post created.');

    $post = Post::firstWhere('slug', 'my-first-post');
    expect($post)->not->toBeNull()->and($post->published_at)->toBeNull();
});

it('generates the slug from the title when it is empty', function () {
    $this->post('/admin/posts', validPost(['title' => 'Why Drafts Return 404', 'slug' => '']))
        ->assertRedirect('/admin/posts');

    expect(Post::where('slug', 'why-drafts-return-404')->exists())->toBeTrue();
});

it('rejects an empty title', function () {
    $this->post('/admin/posts', validPost(['title' => '']))->assertSessionHasErrors('title');

    expect(Post::count())->toBe(0);
});

it('rejects a duplicate slug', function () {
    Post::factory()->create(['slug' => 'taken']);

    $this->post('/admin/posts', validPost(['slug' => 'taken']))->assertSessionHasErrors('slug');
});

it('rejects a slug with uppercase letters or underscores', function (string $slug) {
    $this->post('/admin/posts', validPost(['slug' => $slug]))->assertSessionHasErrors('slug');
})->with(['Upper-Case', 'with_underscore', 'double--hyphen', '-leading']);

it('accepts an update that keeps the post own slug', function () {
    $post = Post::factory()->create(['slug' => 'keep-me']);

    $this->put("/admin/posts/{$post->id}", validPost(['slug' => 'keep-me', 'title' => 'Renamed']))
        ->assertRedirect('/admin/posts')
        ->assertSessionHasNoErrors();

    expect($post->fresh()->title)->toBe('Renamed');
});

it('can change the slug because admin urls use the id', function () {
    $post = Post::factory()->create(['slug' => 'old-slug']);

    $this->put("/admin/posts/{$post->id}", validPost(['slug' => 'new-slug']))->assertSessionHasNoErrors();

    expect($post->fresh()->slug)->toBe('new-slug');
    $this->get("/admin/posts/{$post->id}/edit")->assertOk();
});

it('stores the date typed in the display time zone as UTC', function () {
    config(['journal.display_timezone' => 'Europe/Kyiv']);

    $this->post('/admin/posts', validPost(['published_at' => '2030-07-01T12:00']))->assertSessionHasNoErrors();

    // Kyiv is UTC+3 in July.
    expect(Post::first()->published_at->utc()->format('Y-m-d H:i'))->toBe('2030-07-01 09:00');
});

it('shows the stored date again in the display time zone on the edit form', function () {
    config(['journal.display_timezone' => 'Europe/Kyiv']);
    $post = Post::factory()->create(['published_at' => '2030-07-01 09:00:00']);

    $this->get("/admin/posts/{$post->id}/edit")->assertSee('2030-07-01T12:00', false);
});

it('lets the admin see drafts and scheduled posts', function () {
    Post::factory()->draft()->create(['title' => 'Secret draft', 'slug' => 'secret-draft']);
    Post::factory()->scheduled()->create(['title' => 'Secret scheduled', 'slug' => 'secret-scheduled']);

    $this->get('/admin/posts')->assertOk()->assertSee('Secret draft')->assertSee('Secret scheduled');
});

it('deletes a post', function () {
    $post = Post::factory()->create();

    $this->delete("/admin/posts/{$post->id}")->assertRedirect('/admin/posts');

    expect(Post::count())->toBe(0);
});
