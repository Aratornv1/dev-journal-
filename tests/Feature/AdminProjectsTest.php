<?php

use App\Models\Project;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

function validProject(array $overrides = []): array
{
    return array_merge([
        'title' => 'Dev Journal',
        'summary' => 'A blog and a portfolio.',
        'description' => '',
        'repo_url' => 'https://github.com/example/dev-journal',
        'live_url' => '',
        'sort_order' => '',
    ], $overrides);
}

it('lists projects in order with edit and delete actions', function () {
    Project::factory()->create(['title' => 'Second project', 'sort_order' => 2]);
    Project::factory()->create(['title' => 'First project', 'sort_order' => 1]);

    $this->get('/admin/projects')
        ->assertOk()
        ->assertSeeInOrder(['First project', 'Second project'])
        ->assertSee('Edit')
        ->assertSee('Delete');
});

it('shows an empty message when there are no projects', function () {
    $this->get('/admin/projects')->assertOk()->assertSee('No projects yet.');
});

it('shows the project list with a status message after creating a project', function () {
    $this->followingRedirects()
        ->post('/admin/projects', validProject(['title' => 'Brand new project']))
        ->assertOk()
        ->assertSee('Project created.')
        ->assertSee('Brand new project');
});

it('creates a project and defaults the sort order to 0', function () {
    $this->post('/admin/projects', validProject())
        ->assertRedirect('/admin/projects')
        ->assertSessionHas('status', 'Project created.');

    expect(Project::first()->sort_order)->toBe(0);
});

it('rejects a javascript url', function () {
    $this->post('/admin/projects', validProject(['repo_url' => 'javascript:alert(1)']))
        ->assertSessionHasErrors('repo_url');

    expect(Project::count())->toBe(0);
});

it('rejects non-http schemes and accepts http and https', function () {
    $this->post('/admin/projects', validProject(['live_url' => 'ftp://example.com']))->assertSessionHasErrors('live_url');
    $this->post('/admin/projects', validProject(['live_url' => 'http://example.com']))->assertSessionHasNoErrors();
});

it('requires a title and a summary', function () {
    $this->post('/admin/projects', validProject(['title' => '', 'summary' => '']))
        ->assertSessionHasErrors(['title', 'summary']);
});

it('rejects a negative sort order', function () {
    $this->post('/admin/projects', validProject(['sort_order' => '-1']))->assertSessionHasErrors('sort_order');
});

it('updates and deletes a project', function () {
    $project = Project::factory()->create();

    $this->put("/admin/projects/{$project->id}", validProject(['title' => 'Renamed']))->assertRedirect('/admin/projects');
    expect($project->fresh()->title)->toBe('Renamed');

    $this->delete("/admin/projects/{$project->id}")->assertRedirect('/admin/projects');
    expect(Project::count())->toBe(0);
});
