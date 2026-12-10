<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('projects.index', ['projects' => Project::ordered()->get()]);
    }

    public function show(string $slug): View
    {
        return view('projects.show', ['project' => Project::where('slug', $slug)->firstOrFail()]);
    }
}
