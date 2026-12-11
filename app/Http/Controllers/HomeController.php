<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $posts = Post::published()->latest('published_at')->limit(5)->get();

        return view('home', ['posts' => $posts]);
    }
}
