<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Access is controlled by the auth middleware on the admin route group.
        return true;
    }

    protected function prepareForValidation(): void
    {
        // The admin may leave the slug empty. It is then generated from the title.
        if (blank($this->input('slug')) && filled($this->input('title'))) {
            $this->merge(['slug' => Str::slug((string) $this->input('title'))]);
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:220', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $this->uniqueSlugRule()],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'body' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    /**
     * Validated data ready for the model. The date typed in the display time zone is stored in UTC.
     *
     * @return array<string, mixed>
     */
    public function postData(): array
    {
        $data = $this->validated();

        $data['published_at'] = filled($data['published_at'] ?? null)
            ? Carbon::parse($data['published_at'], config('journal.display_timezone'))->utc()
            : null;

        return $data;
    }

    protected function uniqueSlugRule(): Unique
    {
        return Rule::unique('posts', 'slug');
    }
}
