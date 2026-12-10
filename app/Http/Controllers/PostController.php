<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::published()
            ->latest('published_at')
            ->paginate(config('journal.posts_per_page'));

        return view('posts.index', ['posts' => $posts]);
    }

    public function show(string $slug): View
    {
        // Drafts and scheduled posts give 404, so their existence is not revealed (rule P-4).
        $post = Post::published()->where('slug', $slug)->firstOrFail();

        return view('posts.show', [
            'post' => $post,
            'previous' => $post->previousPublished(),
            'next' => $post->nextPublished(),
        ]);
    }
}
