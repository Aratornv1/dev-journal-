<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class PublicProjectController extends Controller
{
    public function index(): Response
    {
        $projects = Project::query()->where('is_published', true)->orderBy('position')->orderBy('id')->get()
            ->map(fn (Project $project): array => [
                'id' => $project->id,
                'name' => $project->name,
                'description' => $project->description,
                'repositoryUrl' => $project->repository_url,
                'demoUrl' => $project->demo_url,
            ])->values()->all();

        return Inertia::render('site/Projects', ['projects' => $projects]);
    }
}
