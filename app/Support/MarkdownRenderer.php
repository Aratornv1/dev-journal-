<?php

namespace App\Support;

use Illuminate\Support\Str;
use League\CommonMark\Extension\CommonMark\Node\Inline\Image;
use League\CommonMark\Extension\DefaultAttributes\DefaultAttributesExtension;

class MarkdownRenderer
{
    /**
     * Turns the Markdown of an article into HTML that is safe to show.
     * Raw HTML is removed and links such as "javascript:" are not allowed.
     */
    public function toHtml(string $markdown): string
    {
        return Str::markdown($markdown, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 20,
            // A line break in the editor stays a line break on the page
            'renderer' => ['soft_break' => "<br />\n"],
            // Photos further down the page are loaded when the reader gets there
            // Given as closures: a plain 'lazy' is also the name of a PHP function, which would be called
            'default_attributes' => [Image::class => ['loading' => fn (): string => 'lazy', 'decoding' => fn (): string => 'async']],
        ], [new DefaultAttributesExtension]);
    }
}
