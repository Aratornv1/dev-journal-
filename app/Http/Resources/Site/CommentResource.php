<?php

namespace App\Http\Resources\Site;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * An approved comment under an article.
 *
 * @property Comment $resource
 */
class CommentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $comment = $this->resource;

        return [
            'id' => $comment->id,
            'authorName' => $comment->author_name,
            'body' => $comment->body,
            'writtenAt' => $comment->created_at?->translatedFormat('j M Y'),
        ];
    }
}
