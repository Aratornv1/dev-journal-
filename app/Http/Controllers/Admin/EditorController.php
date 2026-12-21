<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\MarkdownRenderer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Spatie\Image\Exceptions\CouldNotLoadImage;
use Spatie\Image\Image;

/**
 * Helpers of the article editor: the preview and the photo upload.
 */
class EditorController extends Controller
{
    private const MAX_WIDTH = 1600;

    public function preview(Request $request, MarkdownRenderer $markdown): JsonResponse
    {
        $request->validate(['body' => ['nullable', 'string', 'max:200000']]);

        return response()->json(['html' => $markdown->toHtml($request->string('body')->value())]);
    }

    public function upload(Request $request): JsonResponse
    {
        // No SVG: it can carry scripts
        $request->validate(['image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048', 'dimensions:max_width=6000,max_height=6000']]);

        $file = $request->file('image');
        abort_unless($file instanceof UploadedFile, 422);

        // The stored name is random and the extension comes from the content, not from the sent name
        $path = (string) $file->store('', 'uploads');

        try {
            $this->shrink(Storage::disk('uploads')->path($path));
        } catch (CouldNotLoadImage) {
            // The first bytes looked like a picture, but it cannot be read
            Storage::disk('uploads')->delete($path);

            throw ValidationException::withMessages(['image' => __('This picture is damaged and cannot be read.')]);
        }

        return response()->json(['url' => '/uploads/'.$path], 201);
    }

    /**
     * A page never shows a photo wider than this, so a bigger one only costs the reader time.
     * A GIF is left alone: resizing would stop its animation.
     */
    private function shrink(string $path): void
    {
        if (str_ends_with($path, '.gif')) {
            return;
        }

        $image = Image::load($path);

        if ($image->getWidth() > self::MAX_WIDTH) {
            $image->width(self::MAX_WIDTH)->save();
        }
    }
}
