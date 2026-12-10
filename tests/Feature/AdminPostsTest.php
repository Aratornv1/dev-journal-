<?php

use App\Models\Post;
use App\Models\Project;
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

it('offers a button that inserts a code block into the post body', function () {
    $this->get('/admin/posts/create')
        ->assertOk()
        ->assertSee('Insert code block')
        ->assertSee('js/admin-editor.js', false);
});

it('shows the dashboard with counts', function () {
    Post::factory()->create(['slug' => 'a']);
    Post::factory()->draft()->create(['slug' => 'b']);
    Post::factory()->scheduled()->create(['slug' => 'c']);

    $this->get('/admin')->assertOk()->assertSee('Published posts')->assertSee('Scheduled posts');
});

it('counts published, scheduled and draft posts and projects on the dashboard', function () {
    Post::factory()->count(2)->sequence(fn ($s) => ['slug' => 'published-'.$s->index])->create();
    Post::factory()->scheduled()->create(['slug' => 'scheduled-one']);
    Post::factory()->draft()->count(3)->sequence(fn ($s) => ['slug' => 'draft-'.$s->index])->create();
    Project::factory()->count(4)->create();

    $this->get('/admin')
        ->assertOk()
        ->assertSee('<strong>2</strong> Published posts', false)
        ->assertSee('<strong>1</strong> Scheduled posts', false)
        ->assertSee('<strong>3</strong> Drafts', false)
        ->assertSee('<strong>4</strong> Projects', false);
});

it('paginates the admin post list by the configured page size', function () {
    config(['journal.admin_posts_per_page' => 2]);
    Post::factory()->count(3)->sequence(fn ($s) => ['slug' => 'post-'.$s->index])->create();

    $this->get('/admin/posts')->assertOk()->assertSee('Page 1 of 2');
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
