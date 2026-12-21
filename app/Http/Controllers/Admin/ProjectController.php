<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(): Response
    {
        $projects = Project::query()->orderBy('position')->orderBy('id')->get()->map(fn (Project $project): array => [
            'id' => $project->id,
            'name' => $project->name,
            'description' => $project->description,
            'repository_url' => $project->repository_url,
            'demo_url' => $project->demo_url,
            'position' => $project->position,
            'is_published' => $project->is_published,
        ])->values()->all();

        return Inertia::render('admin/Projects', ['projects' => $projects]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        Project::query()->create($request->validated());

        return $this->done(__('Project saved.'));
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());

        return $this->done(__('Project saved.'));
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return $this->done(__('Project deleted.'));
    }

    private function done(string $message): RedirectResponse
    {
        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return back();
    }
}
