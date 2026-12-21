<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CommentController extends Controller
{
    private const PER_PAGE = 20;

    public function index(): Response
    {
        // Comments that wait come first, then the newest
        $comments = Comment::query()->with('article')
            ->orderByRaw('approved_at is not null')->latest('id')
            ->paginate(self::PER_PAGE)
            ->through(fn (Comment $comment): array => [
                'id' => $comment->id,
                'authorName' => $comment->author_name,
                'body' => $comment->body,
                'isApproved' => $comment->approved_at !== null,
                'writtenAt' => $comment->created_at?->format('j M Y H:i'),
                'article' => $comment->article?->name,
            ]);

        return Inertia::render('admin/Comments', [
            'comments' => $comments,
            'waiting' => Comment::query()->whereNull('approved_at')->count(),
        ]);
    }

    public function approve(Comment $comment): RedirectResponse
    {
        $comment->forceFill(['approved_at' => $comment->approved_at ?? now()])->save();
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Comment approved.')]);

        return back();
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $comment->delete();
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Comment deleted.')]);

        return back();
    }
}
