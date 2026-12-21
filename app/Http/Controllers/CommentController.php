<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function store(CommentRequest $request, string $slug): RedirectResponse
    {
        $article = Article::query()->published()->where('slug', $slug)->firstOrFail();

        // A robot gets the same answer as a person, so it learns nothing
        if (! $request->filled('website')) {
            $article->comments()->create([
                'author_name' => $request->string('author_name')->value(),
                'body' => $request->string('body')->value(),
            ]);
        }

        return back();
    }
}
