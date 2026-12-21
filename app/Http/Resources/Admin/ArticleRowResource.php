<?php

namespace App\Http\Resources\Admin;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * One line of the article list.
 *
 * @property Article $resource
 */
class ArticleRowResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $article = $this->resource;

        return [
            'id' => $article->id,
            'name' => $article->name,
            'status' => $article->trashed() ? 'deleted' : $article->status->value,
            'publishedAt' => $article->published_at?->translatedFormat('j M Y'),
            'readingMinutes' => $article->readingMinutes(),
            'coverUrl' => $article->coverUrl('thumb'),
        ];
    }
}
