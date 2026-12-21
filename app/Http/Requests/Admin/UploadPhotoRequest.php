<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UploadPhotoRequest extends FormRequest
{
    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        // No SVG: it can carry scripts
        return ['image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048', 'dimensions:max_width=6000,max_height=6000']];
    }
}
