<?php

namespace App\Http\Resources\Site;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * An article in a public list.
 *
 * @property Article $resource
 */
class ArticleSummaryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $article = $this->resource;

        return [
            'slug' => $article->slug,
            'name' => $article->name,
            'description' => $article->description,
            'publishedAt' => $article->published_at?->translatedFormat('j M Y'),
            'readingMinutes' => $article->readingMinutes(),
            'coverUrl' => $article->coverUrl('thumb'),
        ];
    }
}
