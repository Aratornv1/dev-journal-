<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Access is controlled by the auth middleware on the admin route group.
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:170', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $this->uniqueSlugRule()],
            'summary' => ['required', 'string', 'max:300'],
            'description' => ['nullable', 'string'],
            // Only http and https: a javascript: link would run code when clicked.
            'repo_url' => ['nullable', 'url:http,https', 'max:255'],
            'live_url' => ['nullable', 'url:http,https', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function projectData(): array
    {
        $data = $this->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;

        // An empty slug is left out: a new project gets one from its title, an old one keeps its address.
        if (blank($data['slug'] ?? null)) {
            unset($data['slug']);
        }

        return $data;
    }

    protected function uniqueSlugRule(): Unique
    {
        return Rule::unique('projects', 'slug');
    }
}
