<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'slug', 'excerpt', 'body', 'published_at'])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    /**
     * Rule P-3: a post is published when published_at is set and is not in the future.
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    /**
     * A post is scheduled when published_at is set and is in the future.
     */
    #[Scope]
    protected function scheduled(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '>', now());
    }

    /**
     * A post is a draft when published_at is not set.
     */
    #[Scope]
    protected function draft(Builder $query): void
    {
        $query->whereNull('published_at');
    }

    public function isPublished(): bool
    {
        return $this->published_at !== null && $this->published_at->lte(now());
    }

    public function isScheduled(): bool
    {
        return $this->published_at !== null && $this->published_at->gt(now());
    }

    /**
     * One of: draft, scheduled, published. The state is never stored.
     */
    public function status(): string
    {
        return match (true) {
            $this->published_at === null => 'draft',
            $this->isScheduled() => 'scheduled',
            default => 'published',
        };
    }

    /**
     * The publication date in the display time zone (see config/journal.php).
     */
    public function localPublishedAt(): ?CarbonInterface
    {
        return $this->published_at?->copy()->timezone(config('journal.display_timezone'));
    }
}
