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
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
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
class Article extends Model
{
    /** @use HasFactory<ArticleFactory> */
    use HasFactory, SoftDeletes;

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
