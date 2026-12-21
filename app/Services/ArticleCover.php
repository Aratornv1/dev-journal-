<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Sets, removes and resizes the cover of an article.
 */
class ArticleCover
{
    public function save(Article $article, ?UploadedFile $file, bool $remove, int $width): void
    {
        if ($file !== null) {
            // A random name, with the extension taken from the content and not from the sent name
            $article->addMedia($file)->usingFileName(Str::random(32).'.'.$file->guessExtension())->toMediaCollection(Article::COVER);
        } elseif ($remove) {
            $article->clearMediaCollection(Article::COVER);
        }

        // Zero means the form did not send a width
        if ($width > 0) {
            $article->load('media')->getFirstMedia(Article::COVER)?->setCustomProperty('width', $width)->save();
        }
    }
}
