<?php

use App\Models\Project;
use App\Models\User;

it('shows only the short description on the project cards', function () {
    $project = Project::factory()->create([
        'title' => 'SEO Auditor',
        'summary' => 'Checks a web page.',
        'description' => 'The long guide.',
    ]);

    foreach (['/projects', '/'] as $page) {
        $this->get($page)
            ->assertOk()
            ->assertSee('Checks a web page.')
            ->assertDontSee('The long guide.')
            ->assertSee('href="'.route('projects.show', $project->slug).'"', false);
    }
});

it('shows the project page with its text rendered from Markdown', function () {
    Project::factory()->create([
        'title' => 'SEO Auditor',
        'description' => "## How to use it\n\n<script>alert(1)</script>",
        'repo_url' => 'https://github.com/example/seo',
    ]);

    $this->get('/projects/seo-auditor')
        ->assertOk()
        ->assertSee('<h2>How to use it</h2>', false)
        ->assertSee('https://github.com/example/seo', false)
        ->assertDontSee('<script>alert(1)</script>', false);
});

it('offers a theme switch on every page', function () {
    $this->get('/projects')
        ->assertOk()
        ->assertSee('data-theme-toggle', false)
        ->assertSee('js/theme.js', false);
});

it('returns 404 for an unknown project', function () {
    $this->get('/projects/does-not-exist')->assertNotFound();
});

it('gives every project its own slug, also when titles repeat', function () {
    $first = Project::factory()->create(['title' => 'Same name']);
    $second = Project::factory()->create(['title' => 'Same name']);

    expect($first->slug)->toBe('same-name')->and($second->slug)->toBe('same-name-2');
});

it('lets the admin choose the slug and rejects one that is taken or malformed', function () {
    $this->actingAs(User::factory()->create());
    Project::factory()->create(['title' => 'Taken']);
    $data = ['title' => 'Another', 'summary' => 'Text.'];

    $this->post('/admin/projects', [...$data, 'slug' => 'taken'])->assertSessionHasErrors('slug');
    $this->post('/admin/projects', [...$data, 'slug' => 'Bad Slug'])->assertSessionHasErrors('slug');
    $this->post('/admin/projects', [...$data, 'slug' => 'my-choice'])->assertSessionHasNoErrors();

    $this->get('/projects/my-choice')->assertOk();
});

it('keeps the address when a project is updated with an empty slug', function () {
    $this->actingAs(User::factory()->create());
    $project = Project::factory()->create(['title' => 'Old name']);

    $this->put("/admin/projects/{$project->id}", ['title' => 'New name', 'summary' => 'Text.', 'slug' => ''])
        ->assertSessionHasNoErrors();

    expect($project->fresh()->slug)->toBe('old-name');
});
