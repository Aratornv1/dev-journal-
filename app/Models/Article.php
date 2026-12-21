<?php

namespace App\Models;

use App\Enums\ArticleStatus;
use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Carbon;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $translation_of_id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property string $body
 * @property string $locale
 * @property ArticleStatus $status
 * @property Carbon|null $published_at
 * @property Carbon|null $deleted_at
 */
#[Fillable(['name', 'slug', 'description', 'body', 'locale', 'status', 'published_at'])]
class Article extends Model implements HasMedia
{
    /** @use HasFactory<ArticleFactory> */
    use HasFactory, InteractsWithMedia, SoftDeletes;

    public const COVER = 'cover';

    private const WORDS_PER_MINUTE = 200;

    /**
     * Articles readers may see: published, with a publication time that has come. Soft deleted ones are already left out.
     *
     * @param  Builder<Article>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('status', ArticleStatus::Published)->where('published_at', '<=', now());
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo<Article, $this>
     */
    public function translationOf(): BelongsTo
    {
        return $this->belongsTo(self::class, 'translation_of_id');
    }

    /**
     * @return HasOne<Article, $this>
     */
    public function translation(): HasOne
    {
        return $this->hasOne(self::class, 'translation_of_id');
    }

    // The same text in the other language, when readers may see it
    public function publishedCounterpart(): ?Article
    {
        return self::query()->published()
            ->where(fn (Builder $query) => $query->where('translation_of_id', $this->id)->orWhere('id', $this->translation_of_id))
            ->first();
    }

    /**
     * For public lists: an article written in two languages appears once, in the language of the visitor.
     *
     * @param  Builder<Article>  $query
     */
    #[Scope]
    protected function onceFor(Builder $query, string $locale): void
    {
        $query->where(fn (Builder $query) => $query->where('articles.locale', $locale)->orWhereNotExists(
            fn (QueryBuilder $other) => $other->from('articles as other')
                ->where('other.locale', $locale)
                ->where('other.status', ArticleStatus::Published)
                ->where('other.published_at', '<=', now())
                ->whereNull('other.deleted_at')
                ->where(fn (QueryBuilder $pair) => $pair->whereColumn('other.translation_of_id', 'articles.id')->orWhereColumn('other.id', 'articles.translation_of_id')),
        ));
    }

    /**
     * @return HasMany<Comment, $this>
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function registerMediaCollections(): void
    {
        // One cover per article, in public/uploads like the photos of the text. A new one replaces the old file
        $this->addMediaCollection(self::COVER)->singleFile()->useDisk('uploads')->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        // Made at upload time: the project has no queue worker
        $this->addMediaConversion('thumb')->nonQueued()->fit(Fit::Crop, 600, 338);
        $this->addMediaConversion('large')->nonQueued()->fit(Fit::Max, 1600, 900);
    }

    public function coverUrl(string $conversion): ?string
    {
        $url = $this->getFirstMediaUrl(self::COVER, $conversion);

        return $url === '' ? null : $url;
    }

    // Percent of the text column the cover takes on the article page
    public function coverWidth(): int
    {
        $width = $this->getFirstMedia(self::COVER)?->getCustomProperty('width');

        return is_int($width) ? $width : 100;
    }

    public function readingMinutes(): int
    {
        // The data of charts and diagrams is not read as text
        $text = (string) preg_replace('/^```(?:chart|mermaid)\b.*?^```/ms', '', $this->body);

        // Counts runs of non-space characters, so it works for Cyrillic text too
        $words = (int) preg_match_all('/\S+/u', $text);

        return max(1, (int) ceil($words / self::WORDS_PER_MINUTE));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ArticleStatus::class,
            'published_at' => 'datetime',
        ];
    }
}
