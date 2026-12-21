<?php

namespace App\Support;

use Illuminate\Support\Str;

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
        ]);
    }
}
