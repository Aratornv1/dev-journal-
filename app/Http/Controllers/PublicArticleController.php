<?php

namespace App\Http\Controllers;

use App\Http\Resources\Site\ArticleSummaryResource;
use App\Http\Resources\Site\CommentResource;
use App\Models\Article;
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

        $counterpart = $article->publishedCounterpart();

        return Inertia::render('site/Article', [
            'article' => [
                ...$this->summary($article),
                'coverUrl' => $article->coverUrl('large'),
                'coverWidth' => $article->coverWidth(),
                'html' => $markdown->toHtml($article->body),
                'locale' => $article->locale,
                'translation' => $counterpart === null ? null : ['slug' => $counterpart->slug, 'locale' => $counterpart->locale],
            ],
            'comments' => CommentResource::collection($article->comments()->whereNotNull('approved_at')->oldest('id')->get())->resolve(),
        ]);
    }

    /**
     * @return Builder<Article>
     */
    private function newestFirst(): Builder
    {
        // The id keeps the order stable when two articles have the same publication time
        return Article::query()->published()->onceFor(app()->getLocale())->with('media')->latest('published_at')->latest('id');
    }

    /**
     * @return array<array-key, mixed>
     */
    private function summary(Article $article): array
    {
        return (new ArticleSummaryResource($article))->resolve();
    }
}
