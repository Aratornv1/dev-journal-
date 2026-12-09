<?php

namespace App\Http\Requests;

use App\Models\Post;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class UpdatePostRequest extends StorePostRequest
{
    /**
     * When updating, the post's own slug is ignored in the unique check.
     */
    protected function uniqueSlugRule(): Unique
    {
        /** @var Post $post */
        $post = $this->route('post');

        return Rule::unique('posts', 'slug')->ignore($post->id);
    }
}
