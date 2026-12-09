<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        // The term is optional so that /search shows an empty search form.
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $query = trim($validated['q'] ?? '');

        // Only published posts, newest first, split into pages.
        // withQueryString() keeps ?q=... in the pagination links.
        $posts = $query === ''
            ? null
            : Post::published()
                ->where('title', 'like', '%'.$query.'%')
                ->latest('published_at')
                ->paginate(config('journal.posts_per_page'))
                ->withQueryString();

        return view('search', [
            'posts' => $posts,
            'query' => $query,
        ]);
    }
}
