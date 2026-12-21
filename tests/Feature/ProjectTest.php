<?php

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

const PROJECT = ['name' => 'Blog', 'description' => 'A small blog', 'repository_url' => 'https://github.com/a/b', 'demo_url' => '', 'position' => 1, 'is_published' => true];

test('the site shows published projects in their order', function () {
    Project::factory()->create(['name' => 'second', 'position' => 2]);
    Project::factory()->create(['name' => 'first', 'position' => 1]);
    Project::factory()->create(['name' => 'hidden', 'is_published' => false]);

    $this->get('/projects')->assertInertia(fn (Assert $page) => $page
        ->has('projects', 2)->where('projects.0.name', 'first')->where('projects.1.name', 'second'));
});

test('an admin adds, changes and deletes a project', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->post('/admin/projects', PROJECT)->assertSessionHasNoErrors();
    $project = Project::query()->sole();

    $this->put("/admin/projects/{$project->id}", [...PROJECT, 'name' => 'Journal'])->assertSessionHasNoErrors();
    expect($project->refresh()->name)->toBe('Journal');

    $this->delete("/admin/projects/{$project->id}");
    expect(Project::query()->count())->toBe(0);
});

test('a link must be a web address', function (string $url) {
    $this->actingAs(User::factory()->admin()->create())
        ->post('/admin/projects', [...PROJECT, 'repository_url' => $url])->assertSessionHasErrors('repository_url');
})->with(['javascript:alert(1)', 'data:text/html,x', 'not a link']);

test('only admins manage projects', function () {
    $this->actingAs(User::factory()->create());

    $this->get('/admin/projects')->assertForbidden();
    $this->post('/admin/projects', PROJECT)->assertForbidden();
});
