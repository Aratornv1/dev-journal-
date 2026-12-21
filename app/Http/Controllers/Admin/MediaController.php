<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The photos uploaded for article texts. Covers live in their own folders and belong to their article.
 */
class MediaController extends Controller
{
    public function index(): Response
    {
        $disk = Storage::disk('uploads');

        // All texts that show an uploaded file, read once for the whole page
        $texts = Article::query()->withTrashed()->where('body', 'like', '%/uploads/%')->pluck('body')->all();

        $photos = collect($disk->files())
            ->filter(fn (string $file): bool => $this->isPhoto($file))
            ->map(fn (string $file): array => [
                'file' => $file,
                'url' => '/uploads/'.$file,
                'kilobytes' => (int) ceil($disk->size($file) / 1024),
                'usedIn' => count(array_filter($texts, fn (mixed $text): bool => is_string($text) && str_contains($text, '/uploads/'.$file))),
                'changed' => $disk->lastModified($file),
            ])
            ->sortByDesc('changed')
            ->values()
            ->all();

        return Inertia::render('admin/Media', ['photos' => $photos]);
    }

    public function destroy(string $file): RedirectResponse
    {
        $disk = Storage::disk('uploads');
        abort_unless($this->isPhoto($file) && $disk->exists($file), 404);

        // A photo that an article shows must not disappear, even from a deleted article that can be restored
        if ($this->usedIn($file) > 0) {
            Inertia::flash('toast', ['type' => 'error', 'message' => __('An article uses this photo.')]);

            return back();
        }

        $disk->delete($file);
        Inertia::flash('toast', ['type' => 'success', 'message' => __('Photo deleted.')]);

        return back();
    }

    // The name pattern also keeps paths such as "../" out
    private function isPhoto(string $file): bool
    {
        return preg_match('/^[A-Za-z0-9]+\.(png|jpe?g|webp|gif)$/', $file) === 1;
    }

    private function usedIn(string $file): int
    {
        return Article::query()->withTrashed()->where('body', 'like', '%/uploads/'.$file.'%')->count();
    }
}
