<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Spatie\Image\Exceptions\CouldNotLoadImage;
use Spatie\Image\Image;

/**
 * Keeps the photos of article texts in public/uploads.
 */
class PhotoStorage
{
    // A page never shows a photo wider than this, so a bigger one only costs the reader time
    private const MAX_WIDTH = 1600;

    /**
     * Stores the photo and returns its address.
     *
     * @throws ValidationException when the picture cannot be read
     */
    public function store(UploadedFile $file): string
    {
        // The stored name is random and the extension comes from the content, not from the sent name
        $path = (string) $file->store('', 'uploads');

        try {
            $this->shrink(Storage::disk('uploads')->path($path));
        } catch (CouldNotLoadImage) {
            // The first bytes looked like a picture, but it cannot be read
            Storage::disk('uploads')->delete($path);

            throw ValidationException::withMessages(['image' => __('This picture is damaged and cannot be read.')]);
        }

        return '/uploads/'.$path;
    }

    // A GIF is left alone: resizing would stop its animation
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
