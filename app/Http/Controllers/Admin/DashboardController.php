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
        $published = Post::published()->count();
        $total = Post::count();
        $scheduled = Post::whereNotNull('published_at')->where('published_at', '>', now())->count();

        return view('admin.dashboard', [
            'counts' => [
                'Published posts' => $published,
                'Scheduled posts' => $scheduled,
                'Drafts' => $total - $published - $scheduled,
                'Projects' => Project::count(),
            ],
        ]);
    }
}
