<?php

namespace App\Http\Requests\Admin;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Locale;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ArticleRequest extends FormRequest
{
    /**
     * An empty slug is made from the name.
     */
    protected function prepareForValidation(): void
    {
        $slug = $this->string('slug')->trim()->value();

        $this->merge(['slug' => Str::slug($slug !== '' ? $slug : $this->string('name')->value())]);
    }

    /**
     * @return array<string, array<int, ValidationRule|\Stringable|string>>
     */
    public function rules(): array
    {
        $article = $this->route('article');

        return [
            'name' => ['required', 'string', 'max:255'],
            // Soft deleted articles keep their slug, so they can be restored
            'slug' => ['required', 'string', 'max:255', Rule::unique(Article::class)->ignore($article instanceof Article ? $article->id : null)],
            'description' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'locale' => ['required', Rule::exists(Locale::class, 'code')],
            'status' => ['required', Rule::enum(ArticleStatus::class)],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
