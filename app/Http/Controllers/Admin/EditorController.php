<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\MarkdownRenderer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

/**
 * Helpers of the article editor: the preview and the photo upload.
 */
class EditorController extends Controller
{
    public function preview(Request $request, MarkdownRenderer $markdown): JsonResponse
    {
        $request->validate(['body' => ['nullable', 'string', 'max:200000']]);

        return response()->json(['html' => $markdown->toHtml($request->string('body')->value())]);
    }

    public function upload(Request $request): JsonResponse
    {
        // No SVG: it can carry scripts
        $request->validate(['image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048']]);

        $file = $request->file('image');
        abort_unless($file instanceof UploadedFile, 422);

        // The stored name is random and the extension comes from the content, not from the sent name
        $path = (string) $file->store('', 'uploads');

        return response()->json(['url' => '/uploads/'.$path], 201);
    }
}
