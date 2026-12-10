<?php

namespace App\Support;

use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Tempest\Highlight\CommonMark\HighlightExtension;

class Markdown
{
    /**
     * Turns the Markdown typed in the admin area into safe HTML. Raw HTML is shown as text
     * and unsafe links are removed. Code blocks get syntax highlighting on the server;
     * the colours are in public/css/site.css.
     */
    public static function toHtml(string $text): HtmlString
    {
        return new HtmlString(Str::markdown($text, [
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
            // A single line break in the text stays a line break on the page.
            'renderer' => ['soft_break' => "<br />\n"],
        ], [new HighlightExtension]));
    }
}
