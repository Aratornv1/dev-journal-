<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use App\Support\MarkdownRenderer;
use Illuminate\Database\Eloquent\Builder;
use Inertia\Inertia;
use Inertia\Response;

class PublicArticleController extends Controller
{
    private const LATEST = 3;

    private const PER_PAGE = 6;

    public function home(): Response
    {
        $latest = $this->newestFirst()->limit(self::LATEST)->get()->map($this->summary(...))->values()->all();

        return Inertia::render('site/Home', ['articles' => $latest]);
    }

    public function index(): Response
    {
        return Inertia::render('site/Articles', [
            'articles' => $this->newestFirst()->paginate(self::PER_PAGE)->through($this->summary(...)),
        ]);
    }

    public function show(string $slug, MarkdownRenderer $markdown): Response
    {
        $article = Article::query()->published()->where('slug', $slug)->firstOrFail();

        return Inertia::render('site/Article', [
            'article' => [
                ...$this->summary($article),
                'coverUrl' => $article->coverUrl('large'),
                'coverWidth' => $article->coverWidth(),
                'html' => $markdown->toHtml($article->body),
                'locale' => $article->locale,
            ],
            'comments' => $article->comments()->whereNotNull('approved_at')->oldest('id')->get()
                ->map(fn (Comment $comment): array => [
                    'id' => $comment->id,
                    'authorName' => $comment->author_name,
                    'body' => $comment->body,
                    'writtenAt' => $comment->created_at?->format('j M Y'),
                ])->values()->all(),
        ]);
    }

    /**
     * @return Builder<Article>
     */
    private function newestFirst(): Builder
    {
        // The id keeps the order stable when two articles have the same publication time
        return Article::query()->published()->with('media')->latest('published_at')->latest('id');
    }

    /**
     * @return array{slug: string, name: string, description: string|null, publishedAt: string|null, readingMinutes: int, coverUrl: string|null}
     */
    private function summary(Article $article): array
    {
        return [
            'slug' => $article->slug,
            'name' => $article->name,
            'description' => $article->description,
            'publishedAt' => $article->published_at?->format('j M Y'),
            'readingMinutes' => $article->readingMinutes(),
            'coverUrl' => $article->coverUrl('thumb'),
        ];
    }
}
