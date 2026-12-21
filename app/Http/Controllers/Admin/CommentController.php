<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\CommentResource;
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
            ->through(fn (Comment $comment): array => (new CommentResource($comment))->resolve());

        return Inertia::render('admin/Comments', [
            'comments' => $comments,
            'waiting' => Comment::query()->whereNull('approved_at')->count(),
        ]);
    }

    public function approve(Comment $comment): RedirectResponse
    {
        $comment->forceFill(['approved_at' => $comment->approved_at ?? now()])->save();
        $this->toast(__('Comment approved.'));

        return back();
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $comment->delete();
        $this->toast(__('Comment deleted.'));

        return back();
    }
}
