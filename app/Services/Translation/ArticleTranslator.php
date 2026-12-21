<?php

namespace App\Services\Translation;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * Makes an English draft of a Ukrainian article. The original is not changed.
 */
class ArticleTranslator
{
    public function __construct(private readonly MarkdownTranslator $translator) {}

    /**
     * @throws TranslationException
     */
    public function draftFor(Article $original, User $author): Article
    {
        [$name, $description, $body] = $this->translator->toEnglish([$original->name, (string) $original->description, $original->body]);

        $draft = new Article([
            'name' => Str::limit($name, 250, ''),
            'slug' => $this->freeSlug($name),
            'description' => $description === '' ? null : Str::limit($description, 497),
            'body' => $body,
            'locale' => 'en',
            'status' => ArticleStatus::Draft,
        ]);
        $draft->author()->associate($author);
        $draft->translationOf()->associate($original);
        $draft->save();

        $original->getFirstMedia(Article::COVER)?->copy($draft, Article::COVER, 'uploads');

        return $draft;
    }

    // Deleted articles keep their slug, so they count as taken
    private function freeSlug(string $name): string
    {
        $base = Str::limit(Str::slug($name), 240, '') ?: 'article';
        $slug = $base;

        for ($number = 2; Article::query()->withTrashed()->where('slug', $slug)->exists(); $number++) {
            $slug = "{$base}-{$number}";
        }

        return $slug;
    }
}
