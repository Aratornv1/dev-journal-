<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\User;
use App\Services\Translation\ArticleTranslator;
use App\Services\Translation\TranslationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TranslationController extends Controller
{
    public function store(Request $request, Article $article, ArticleTranslator $translator): RedirectResponse
    {
        abort_unless($article->locale === 'uk', 422, 'Only Ukrainian articles are translated.');
        $author = $request->user();
        abort_unless($author instanceof User, 403);

        // One translation per article: a second click opens it
        $existing = $article->translation;

        if ($existing !== null) {
            return to_route('admin.articles.edit', $existing);
        }

        try {
            $draft = $translator->draftFor($article, $author);
        } catch (TranslationException $exception) {
            $this->toast($exception->getMessage(), 'error');

            return back();
        }

        $this->toast(__('English draft created. Check it before publishing.'));

        return to_route('admin.articles.edit', $draft);
    }
}
