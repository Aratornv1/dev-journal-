<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PhotoStorage;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The photos uploaded for article texts. Covers belong to their article.
 */
class MediaController extends Controller
{
    public function __construct(private readonly PhotoStorage $photos) {}

    public function index(): Response
    {
        return Inertia::render('admin/Media', ['photos' => $this->photos->all()]);
    }

    public function destroy(string $file): RedirectResponse
    {
        abort_unless($this->photos->exists($file), 404);

        // A photo that an article shows must not disappear
        if ($this->photos->isUsed($file)) {
            $this->toast(__('An article uses this photo.'), 'error');

            return back();
        }

        $this->photos->delete($file);
        $this->toast(__('Photo deleted.'));

        return back();
    }
}
