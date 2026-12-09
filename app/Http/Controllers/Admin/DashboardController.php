<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Project;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'Published posts' => Post::published()->count(),
                'Scheduled posts' => Post::scheduled()->count(),
                'Drafts' => Post::draft()->count(),
                'Projects' => Project::count(),
            ],
        ]);
    }
}
