<?php

namespace App\Services\Translation;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

/**
 * https://developers.deepl.com/docs/api-reference/translate
 */
class DeepL
{
    // The most texts one request may carry
    private const BATCH = 50;

    /**
     * Translates Ukrainian texts into English. Parts inside <x></x> are left as they are.
     *
     * @param  list<string>  $texts  XML: special characters are escaped
     * @return list<string>
     *
     * @throws TranslationException
     */
    public function toEnglish(array $texts): array
    {
        $key = config('services.deepl.key');

        if (! is_string($key) || $key === '') {
            throw new TranslationException(__('Add DEEPL_API_KEY to the .env file to translate articles.'));
        }

        $url = str_ends_with($key, ':fx') ? 'https://api-free.deepl.com/v2/translate' : 'https://api.deepl.com/v2/translate';
        $result = [];

        foreach (array_chunk($texts, self::BATCH) as $batch) {
            try {
                $response = Http::withHeaders(['Authorization' => 'DeepL-Auth-Key '.$key])->timeout(30)->post($url, [
                    'text' => $batch,
                    'source_lang' => 'UK',
                    'target_lang' => 'EN-GB',
                    'tag_handling' => 'xml',
                    'ignore_tags' => ['x'],
                    'preserve_formatting' => true,
                ]);
            } catch (ConnectionException) {
                throw new TranslationException(__('DeepL cannot be reached. Try again later.'));
            }

            if ($response->failed()) {
                throw new TranslationException(match ($response->status()) {
                    403 => __('DeepL does not accept the API key.'),
                    456 => __('The DeepL character limit is used up.'),
                    default => __('DeepL returned an error. Try again later.'),
                });
            }

            $translated = $response->json('translations.*.text');

            if (! is_array($translated) || count($translated) !== count($batch)) {
                throw new TranslationException(__('DeepL returned an error. Try again later.'));
            }

            foreach ($translated as $text) {
                $result[] = is_string($text) ? $text : '';
            }
        }

        return $result;
    }
}
