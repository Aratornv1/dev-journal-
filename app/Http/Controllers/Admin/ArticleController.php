<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ArticleStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Http\Resources\Admin\ArticleFormResource;
use App\Http\Resources\Admin\ArticleRowResource;
use App\Models\Article;
use App\Models\ArticleStatusOption;
use App\Models\Locale;
use App\Services\ArticleCover;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Inertia\Inertia;
use Inertia\Response;

class ArticleController extends Controller
{
    private const PER_PAGE = 10;

    public function __construct(private readonly ArticleCover $cover) {}

    public function index(Request $request): Response
    {
        $filter = $request->string('status')->value();
        $query = Article::query()->with('media')->latest('id');

        if ($filter === 'deleted') {
            $query->onlyTrashed();
        } elseif (ArticleStatus::tryFrom($filter) !== null) {
            $query->where('status', $filter);
        } else {
            $filter = 'all';
        }

        $articles = $query->paginate(self::PER_PAGE)->withQueryString()
            ->through(fn (Article $article): array => (new ArticleRowResource($article))->resolve());

        return Inertia::render('admin/Articles', ['articles' => $articles, 'filter' => $filter]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/ArticleEdit', ['article' => null, ...$this->options()]);
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $user = $request->user() ?? throw new AuthenticationException;

        $article = new Article($request->attributesFor(null));
        $article->author()->associate($user);
        $article->save();
        $this->saveCover($request, $article);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Article created.')]);

        return to_route('admin.articles.edit', $article);
    }

    public function edit(Article $article): Response
    {
        return Inertia::render('admin/ArticleEdit', [...$this->options(), 'article' => (new ArticleFormResource($article))->resolve()]);
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $article->update($request->attributesFor($article));
        $this->saveCover($request, $article);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Article saved.')]);

        return back();
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Article deleted. You can restore it.')]);

        return back();
    }

    public function restore(Article $article): RedirectResponse
    {
        $article->restore();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Article restored.')]);

        return back();
    }

    private function saveCover(ArticleRequest $request, Article $article): void
    {
        $file = $request->file('cover');

        $this->cover->save($article, $file instanceof UploadedFile ? $file : null, $request->boolean('remove_cover'), $request->integer('cover_width'));
    }

    /**
     * The choices of the status and language fields.
     *
     * @return array{statuses: array<int, array{code: string, name: string}>, locales: array<int, array{code: string, name: string}>}
     */
    private function options(): array
    {
        return [
            'statuses' => ArticleStatusOption::query()->get()
                ->map(fn (ArticleStatusOption $status): array => ['code' => $status->code, 'name' => $status->name])->values()->all(),
            'locales' => Locale::query()->orderBy('name')->get()
                ->map(fn (Locale $locale): array => ['code' => $locale->code, 'name' => $locale->name])->values()->all(),
        ];
    }
}
