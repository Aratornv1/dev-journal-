<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ArticleStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use App\Models\ArticleStatusOption;
use App\Models\Locale;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ArticleController extends Controller
{
    private const PER_PAGE = 10;

    // The format of a datetime-local input; times are in the application time zone (UTC)
    private const INPUT_FORMAT = 'Y-m-d\TH:i';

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

        $articles = $query->paginate(self::PER_PAGE)->withQueryString()->through(fn (Article $article): array => [
            'id' => $article->id,
            'name' => $article->name,
            'status' => $article->trashed() ? 'deleted' : $article->status->value,
            'publishedAt' => $article->published_at?->format('j M Y'),
            'readingMinutes' => $article->readingMinutes(),
            'coverUrl' => $article->coverUrl('thumb'),
        ]);

        return Inertia::render('admin/Articles', ['articles' => $articles, 'filter' => $filter]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/ArticleEdit', ['article' => null, ...$this->options()]);
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $user = $request->user() ?? throw new AuthenticationException;

        $article = new Article($this->attributes($request, null));
        $article->author()->associate($user);
        $article->save();
        $this->saveCover($request, $article);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Article created.')]);

        return to_route('admin.articles.edit', $article);
    }

    public function edit(Article $article): Response
    {
        return Inertia::render('admin/ArticleEdit', [...$this->options(), 'article' => [
            'id' => $article->id,
            'name' => $article->name,
            'slug' => $article->slug,
            'description' => $article->description,
            'body' => $article->body,
            'locale' => $article->locale,
            'status' => $article->status->value,
            'publishedAt' => $article->published_at?->format(self::INPUT_FORMAT),
            'readingMinutes' => $article->readingMinutes(),
            'coverUrl' => $article->coverUrl('thumb'),
            'coverWidth' => $article->coverWidth(),
        ]]);
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $article->update($this->attributes($request, $article));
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

        if ($file instanceof UploadedFile) {
            // A random name, with the extension taken from the content and not from the sent name
            $article->addMedia($file)->usingFileName(Str::random(32).'.'.$file->guessExtension())->toMediaCollection(Article::COVER);
        } elseif ($request->boolean('remove_cover')) {
            $article->clearMediaCollection(Article::COVER);
        }

        $width = $request->integer('cover_width');

        if ($width > 0) {
            $article->load('media')->getFirstMedia(Article::COVER)?->setCustomProperty('width', $width)->save();
        }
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

    /**
     * @return array<string, mixed>
     */
    private function attributes(ArticleRequest $request, ?Article $article): array
    {
        /** @var array<string, mixed> $data */
        $data = $request->validated();
        // The picture is stored by saveCover, it is not a column of the article
        unset($data['cover'], $data['remove_cover'], $data['cover_width']);
        $input = $request->string('published_at')->value();
        $current = $article?->published_at;

        if ($input !== '') {
            // The input has no seconds: keep the stored time when the minute did not change
            $data['published_at'] = $current?->format(self::INPUT_FORMAT) === $input ? $current : Carbon::parse($input);
        } elseif ($request->string('status')->value() === ArticleStatus::Published->value) {
            $data['published_at'] = $current ?? now();
        } else {
            $data['published_at'] = null;
        }

        return $data;
    }
}
