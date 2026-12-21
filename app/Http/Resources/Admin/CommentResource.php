<?php

namespace App\Http\Resources\Admin;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * One comment in the moderation list.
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
            'isApproved' => $comment->approved_at !== null,
            'writtenAt' => $comment->created_at?->translatedFormat('j M Y H:i'),
            'article' => $comment->article?->name,
        ];
    }
}
