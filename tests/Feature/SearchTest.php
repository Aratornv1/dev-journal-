<?php

use App\Models\Post;

it('shows an empty search form without a term', function () {
    $this->get('/search')
        ->assertOk()
        ->assertSee('Search posts by title')
        ->assertDontSee('Results for');
});

it('finds a published post by part of its title', function () {
    Post::factory()->create(['title' => 'Learning Laravel routing', 'slug' => 'learning-laravel-routing']);
    Post::factory()->create(['title' => 'Cooking notes', 'slug' => 'cooking-notes']);

    $this->get('/search?q=laravel')
        ->assertOk()
        ->assertSee('Learning Laravel routing')
        ->assertDontSee('Cooking notes');
});

it('does not find drafts or scheduled posts', function () {
    Post::factory()->draft()->create(['title' => 'Hidden draft about Laravel', 'slug' => 'hidden-draft']);
    Post::factory()->scheduled()->create(['title' => 'Hidden scheduled about Laravel', 'slug' => 'hidden-scheduled']);

    $this->get('/search?q=laravel')
        ->assertOk()
        ->assertSee('No posts found.')
        ->assertDontSee('Hidden draft about Laravel')
        ->assertDontSee('Hidden scheduled about Laravel');
});

it('shows a message when nothing matches', function () {
    Post::factory()->create(['title' => 'Learning Laravel routing', 'slug' => 'learning-laravel-routing']);

    $this->get('/search?q=nothing-like-this')
        ->assertOk()
        ->assertSee('No posts found.');
});

it('rejects a term longer than 100 characters', function () {
    $this->get('/search?q='.str_repeat('a', 101))->assertSessionHasErrors('q');
});

it('keeps the search term in the pagination links', function () {
    Post::factory()->count(12)->sequence(fn ($s) => [
        'title' => 'Laravel tip '.$s->index,
        'slug' => 'laravel-tip-'.$s->index,
        'published_at' => now()->subMinutes($s->index + 1),
    ])->create();

    $this->get('/search?q=Laravel')
        ->assertOk()
        ->assertSee('Page 1 of 2')
        ->assertSee('q=Laravel', false);

    $this->get('/search?q=Laravel&page=2')
        ->assertOk()
        ->assertSee('Page 2 of 2');
});

it('shows the search term as text and does not execute it', function () {
    $this->get('/search?q='.urlencode('<script>alert(1)</script>'))
        ->assertOk()
        ->assertDontSee('<script>alert(1)</script>', false);
});
