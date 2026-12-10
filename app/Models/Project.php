<?php

namespace App\Models;

use App\Support\Markdown;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

#[Fillable(['title', 'slug', 'summary', 'description', 'repo_url', 'live_url', 'sort_order'])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        // The slug is the address of the project page. An empty one is made from the title.
        static::saving(function (Project $project): void {
            if (blank($project->slug)) {
                $project->slug = $project->freeSlug();
            }
        });
    }

    /**
     * Rule J-3: order by sort_order ascending, then newest first.
     */
    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderByDesc('created_at')->orderByDesc('id');
    }

    /**
     * The text of the project page: Markdown, rendered the same way as a post body.
     */
    public function descriptionHtml(): HtmlString
    {
        return Markdown::toHtml((string) $this->description);
    }

    /**
     * A slug made from the title that no other project uses.
     */
    private function freeSlug(): string
    {
        $base = Str::slug($this->title) ?: 'project';
        $slug = $base;

        for ($number = 2; self::query()->where('slug', $slug)->whereKeyNot($this->getKey())->exists(); $number++) {
            $slug = $base.'-'.$number;
        }

        return $slug;
    }
}
