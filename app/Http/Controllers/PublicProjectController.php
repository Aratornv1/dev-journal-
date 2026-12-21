<?php

namespace App\Http\Controllers;

use App\Http\Resources\Site\ProjectResource;
use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class PublicProjectController extends Controller
{
    public function index(): Response
    {
        $projects = Project::query()->where('is_published', true)->orderBy('position')->orderBy('id')->get();

        return Inertia::render('site/Projects', ['projects' => ProjectResource::collection($projects)->resolve()]);
    }
}
