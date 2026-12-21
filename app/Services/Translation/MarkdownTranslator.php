<?php

namespace App\Services\Translation;

/**
 * Translates Markdown line by line, so headings, lists and tables keep their shape.
 * Code blocks (also charts and diagrams), inline code and addresses are not translated.
 */
class MarkdownTranslator
{
    // Kept as they are inside a line: inline code, link targets, addresses and table borders
    private const PROTECTED_PARTS = '/(`[^`]*`|\]\([^)]*\)|<https?:[^>]*>|https?:\/\/[^\s)]+|\|)/u';

    // Heading, quote and list marks at the start of a line
    private const MARKS = '/^(\s*(?:(?:#{1,6}|>|[-*+]|\d+[.)])\s+(?:\[[ xX]\]\s+)?)*\s*)(.*)$/u';

    public function __construct(private readonly DeepL $deepl) {}

    /**
     * Translates several Markdown texts in as few requests as possible.
     *
     * @param  list<string>  $documents
     * @return list<string>
     */
    public function toEnglish(array $documents): array
    {
        $lines = [];
        $pieces = [];

        foreach ($documents as $d => $document) {
            $lines[$d] = preg_split('/\R/u', $document) ?: [];
            $fence = null;

            foreach ($lines[$d] as $l => $line) {
                if (preg_match('/^\s*(```|~~~)/', $line, $found) === 1) {
                    $fence = $fence === null ? $found[1] : ($fence === $found[1] ? null : $fence);

                    continue;
                }

                if ($fence !== null || preg_match(self::MARKS, $line, $parts) !== 1) {
                    continue;
                }

                // Nothing to translate: an empty line, a table separator or only code and addresses
                if (preg_match('/\p{L}/u', (string) preg_replace(self::PROTECTED_PARTS, '', $parts[2])) !== 1) {
                    continue;
                }

                $pieces[] = ['document' => $d, 'line' => $l, 'marks' => $parts[1], 'text' => $this->protect($parts[2])];
            }
        }

        $translated = $this->deepl->toEnglish(array_column($pieces, 'text'));

        foreach ($pieces as $i => $piece) {
            $lines[$piece['document']][$piece['line']] = $piece['marks'].$this->restore($translated[$i]);
        }

        return array_values(array_map(fn (array $document): string => implode("\n", $document), $lines));
    }

    private function protect(string $text): string
    {
        $parts = preg_split(self::PROTECTED_PARTS, $text, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [];

        // Every second part is one that the pattern matched
        foreach ($parts as $i => $part) {
            $escaped = htmlspecialchars($part, ENT_XML1 | ENT_NOQUOTES);
            $parts[$i] = $i % 2 === 1 ? "<x>{$escaped}</x>" : $escaped;
        }

        return implode('', $parts);
    }

    private function restore(string $text): string
    {
        return html_entity_decode(str_replace(['<x>', '</x>'], '', $text), ENT_XML1 | ENT_QUOTES);
    }
}
