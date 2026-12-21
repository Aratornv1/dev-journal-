<?php

namespace App\Services;

use App\Models\Article;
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

        return $this->url($path);
    }

    /**
     * The photos of article texts, the newest first.
     *
     * @return list<array{file: string, url: string, kilobytes: int, usedIn: int}>
     */
    public function all(): array
    {
        $disk = Storage::disk('uploads');
        // Read once for the whole list, not once for each photo
        $texts = $this->textsWithPhotos();

        return array_values(collect($disk->files())
            ->filter(fn (string $file): bool => $this->isPhotoName($file))
            ->sortByDesc(fn (string $file): int => $disk->lastModified($file))
            ->map(fn (string $file): array => [
                'file' => $file,
                'url' => $this->url($file),
                'kilobytes' => (int) ceil($disk->size($file) / 1024),
                'usedIn' => $this->countUses($file, $texts),
            ])
            ->all());
    }

    public function exists(string $file): bool
    {
        return $this->isPhotoName($file) && Storage::disk('uploads')->exists($file);
    }

    public function isUsed(string $file): bool
    {
        return $this->countUses($file, $this->textsWithPhotos()) > 0;
    }

    public function delete(string $file): void
    {
        Storage::disk('uploads')->delete($file);
    }

    private function url(string $file): string
    {
        return '/uploads/'.$file;
    }

    // Covers live in their own folders. The pattern also keeps paths such as "../" out
    private function isPhotoName(string $file): bool
    {
        return preg_match('/^[A-Za-z0-9]+\.(png|jpe?g|webp|gif)$/', $file) === 1;
    }

    /**
     * Texts of deleted articles count too, because such an article can be restored.
     *
     * @return list<string>
     */
    private function textsWithPhotos(): array
    {
        return array_values(Article::query()->withTrashed()->where('body', 'like', '%/uploads/%')->get(['body'])
            ->map(fn (Article $article): string => $article->body)->all());
    }

    /**
     * @param  list<string>  $texts
     */
    private function countUses(string $file, array $texts): int
    {
        return count(array_filter($texts, fn (string $text): bool => str_contains($text, $this->url($file))));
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
