<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Tempest\Highlight\CommonMark\HighlightExtension;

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

    /**
     * Reading time in whole minutes, at 200 words per minute.
     */
    public function readingMinutes(): int
    {
        $words = (int) preg_match_all('/\S+/u', $this->body);

        return max(1, (int) ceil($words / 200));
    }

    /**
     * Rule P-7: the body is Markdown. Raw HTML is shown as text and unsafe links are removed.
     * Code blocks get syntax highlighting on the server; the colours are in public/css/site.css.
     */
    public function bodyHtml(): HtmlString
    {
        return new HtmlString(Str::markdown($this->body, [
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
            // A single line break in the text stays a line break on the page.
            'renderer' => ['soft_break' => "<br />\n"],
        ], [new HighlightExtension]));
    }

    /**
     * The published post right before this one, or null for the oldest.
     */
    public function previousPublished(): ?self
    {
        return $this->publishedNeighbour('<', 'desc');
    }

    /**
     * The published post right after this one, or null for the newest.
     */
    public function nextPublished(): ?self
    {
        return $this->publishedNeighbour('>', 'asc');
    }

    /**
     * Posts are compared by date, and by ID when two share the same date.
     */
    private function publishedNeighbour(string $operator, string $direction): ?self
    {
        // Inside the model, self::published() would call the scope method itself, so start from query().
        return self::query()
            ->published()
            ->where(fn (Builder $query) => $query
                ->where('published_at', $operator, $this->published_at)
                ->orWhere(fn (Builder $query) => $query
                    ->where('published_at', $this->published_at)
                    ->where('id', $operator, $this->id)))
            ->orderBy('published_at', $direction)
            ->orderBy('id', $direction)
            ->first();
    }
}
