<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CommentRequest extends FormRequest
{
    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'author_name' => ['required', 'string', 'max:60'],
            'body' => ['required', 'string', 'min:2', 'max:2000'],
            // A field people never see; robots fill in every field
            'website' => ['nullable', 'string'],
        ];
    }
}
