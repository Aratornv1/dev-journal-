<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'posts' => Post::published()->latest('published_at')->limit(3)->get(),
            // The featured projects are the first two by sort order (rule J-3).
            'projects' => Project::ordered()->limit(2)->get(),
        ]);
    }
}
