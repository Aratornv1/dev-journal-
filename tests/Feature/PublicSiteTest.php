<?php

use App\Models\Post;
use App\Models\Project;

it('lists only published posts', function () {
    Post::factory()->create(['title' => 'Published one', 'slug' => 'published-one']);
    Post::factory()->draft()->create(['title' => 'Hidden draft', 'slug' => 'hidden-draft']);
    Post::factory()->scheduled()->create(['title' => 'Hidden scheduled', 'slug' => 'hidden-scheduled']);

    $this->get('/posts')
        ->assertOk()
        ->assertSee('Published one')
        ->assertDontSee('Hidden draft')
        ->assertDontSee('Hidden scheduled');
});

it('shows a published post by slug', function () {
    Post::factory()->create(['title' => 'Hello world', 'slug' => 'hello-world']);

    $this->get('/posts/hello-world')->assertOk()->assertSee('Hello world');
});

it('returns 404 for a draft', function () {
    Post::factory()->draft()->create(['slug' => 'a-draft']);

    $this->get('/posts/a-draft')->assertNotFound();
});

it('returns 404 for a scheduled post', function () {
    Post::factory()->scheduled()->create(['slug' => 'a-scheduled-post']);

    $this->get('/posts/a-scheduled-post')->assertNotFound();
});

it('returns 404 for an unknown slug', function () {
    $this->get('/posts/does-not-exist')->assertNotFound();
});

it('paginates the post list', function () {
    Post::factory()->count(12)->sequence(fn ($s) => ['slug' => 'post-'.$s->index, 'published_at' => now()->subMinutes($s->index + 1)])->create();

    $this->get('/posts')->assertOk()->assertSee('Page 1 of 2');
    $this->get('/posts?page=2')->assertOk()->assertSee('Page 2 of 2');
});

it('shows latest posts on the home page', function () {
    Post::factory()->create(['title' => 'Latest news', 'slug' => 'latest-news']);

    $this->get('/')->assertOk()->assertSee('Latest news');
});

it('lists projects ordered by sort order', function () {
    Project::factory()->create(['title' => 'Second project', 'sort_order' => 2]);
    Project::factory()->create(['title' => 'First project', 'sort_order' => 1]);

    $this->get('/projects')
        ->assertOk()
        ->assertSeeInOrder(['First project', 'Second project']);
});

it('shows a post title as text and does not execute it', function () {
    Post::factory()->create(['title' => '<script>alert(1)</script>', 'slug' => 'xss-title']);

    $this->get('/posts')
        ->assertOk()
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
});

it('escapes the post body and keeps line breaks', function () {
    Post::factory()->create(['slug' => 'body-test', 'body' => "line one\n<b>bold</b>"]);

    $this->get('/posts/body-test')
        ->assertOk()
        ->assertSee('line one<br />', false)
        ->assertSee('&lt;b&gt;bold&lt;/b&gt;', false)
        ->assertDontSee('<b>bold</b>', false);
});
