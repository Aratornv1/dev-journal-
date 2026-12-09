<?php

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    $this->freezeTime();
});

it('treats a past date as published', function () {
    $post = Post::factory()->create(['slug' => 'past', 'published_at' => now()->subMinute()]);

    expect($post->isPublished())->toBeTrue()
        ->and($post->status())->toBe('published')
        ->and(Post::published()->count())->toBe(1);
});

it('includes the boundary: a date of now is published', function () {
    $post = Post::factory()->create(['slug' => 'now', 'published_at' => now()]);

    expect($post->isPublished())->toBeTrue()->and(Post::published()->count())->toBe(1);
});

it('treats a future date as scheduled, not published', function () {
    $post = Post::factory()->create(['slug' => 'future', 'published_at' => now()->addSecond()]);

    expect($post->isPublished())->toBeFalse()
        ->and($post->status())->toBe('scheduled')
        ->and(Post::published()->count())->toBe(0);
});

it('treats no date as a draft', function () {
    $post = Post::factory()->draft()->create(['slug' => 'draft']);

    expect($post->isPublished())->toBeFalse()
        ->and($post->status())->toBe('draft')
        ->and(Post::published()->count())->toBe(0);
});
