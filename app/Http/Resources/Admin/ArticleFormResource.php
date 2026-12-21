<?php

namespace App\Http\Resources\Admin;

use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * The values of the article editor.
 *
 * @property Article $resource
 */
class ArticleFormResource extends JsonResource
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
            'slug' => $article->slug,
            'description' => $article->description,
            'body' => $article->body,
            'locale' => $article->locale,
            'status' => $article->status->value,
            'publishedAt' => $article->published_at?->format(ArticleRequest::INPUT_FORMAT),
            'readingMinutes' => $article->readingMinutes(),
            'coverUrl' => $article->coverUrl('thumb'),
            'coverWidth' => $article->coverWidth(),
            'translationId' => $article->translation?->id,
        ];
    }
}
