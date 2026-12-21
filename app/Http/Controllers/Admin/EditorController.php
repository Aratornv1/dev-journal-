<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PreviewRequest;
use App\Http\Requests\Admin\UploadPhotoRequest;
use App\Services\PhotoStorage;
use App\Support\MarkdownRenderer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;

/**
 * Helpers of the article editor: the preview and the photo upload.
 */
class EditorController extends Controller
{
    public function preview(PreviewRequest $request, MarkdownRenderer $markdown): JsonResponse
    {
        return response()->json(['html' => $markdown->toHtml($request->string('body')->value())]);
    }

    public function upload(UploadPhotoRequest $request, PhotoStorage $photos): JsonResponse
    {
        $file = $request->file('image');
        abort_unless($file instanceof UploadedFile, 422);

        return response()->json(['url' => $photos->store($file)], 201);
    }
}
