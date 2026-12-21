<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProjectRequest;
use App\Http\Resources\Admin\ProjectResource;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(): Response
    {
        $projects = Project::query()->orderBy('position')->orderBy('id')->get();

        return Inertia::render('admin/Projects', ['projects' => ProjectResource::collection($projects)->resolve()]);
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
        $this->toast($message);

        return back();
    }
}
