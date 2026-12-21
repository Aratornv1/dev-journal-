<?php

namespace App\Http\Requests\Admin;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Locale;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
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

    // The format of a datetime-local input; times are in the application time zone (UTC)
    public const INPUT_FORMAT = 'Y-m-d\TH:i';

    /**
     * The columns to save. The cover fields are not columns, and the publication time depends on the status.
     *
     * @return array<string, mixed>
     */
    public function attributesFor(?Article $article): array
    {
        /** @var array<string, mixed> $data */
        $data = $this->safe()->except(['cover', 'remove_cover', 'cover_width']);
        $input = $this->string('published_at')->value();
        $current = $article?->published_at;

        if ($input !== '') {
            // The input has no seconds: keep the stored time when the minute did not change
            $data['published_at'] = $current?->format(self::INPUT_FORMAT) === $input ? $current : Carbon::parse($input);
        } elseif ($this->string('status')->value() === ArticleStatus::Published->value) {
            $data['published_at'] = $current ?? now();
        } else {
            $data['published_at'] = null;
        }

        return $data;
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
            // The size limit in pixels stops small files that unpack into huge pictures
            'cover' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=6000,max_height=6000'],
            'remove_cover' => ['boolean'],
            'cover_width' => ['nullable', 'integer', Rule::in([50, 75, 100])],
        ];
    }
}
