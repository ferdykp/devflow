<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;

/**
 * Converts the limited HTML produced by the selfnote editor into Markdown.
 * shortcut: nested lists are flattened and text-align is dropped; switch to league/html-to-markdown if richer HTML must be imported.
 */
class HtmlToMarkdown
{
    public static function convert(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?><div id="md-root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $dom->getElementById('md-root');
        $markdown = $root ? self::children($root) : '';

        return trim((string) preg_replace("/\n{3,}/", "\n\n", (string) preg_replace('/[ \t]+\n/', "\n", $markdown)));
    }

    private static function children(DOMNode $node): string
    {
        $markdown = '';
        foreach ($node->childNodes as $child) {
            $markdown .= self::node($child);
        }

        return $markdown;
    }

    private static function node(DOMNode $node): string
    {
        if ($node instanceof DOMText) {
            return (string) preg_replace('/\s+/', ' ', $node->textContent);
        }
        if (! $node instanceof DOMElement) {
            return '';
        }

        $tag = strtolower($node->tagName);
        $inner = fn (): string => trim(self::children($node));

        return match ($tag) {
            'p', 'div' => "\n\n".$inner()."\n\n",
            'br' => "  \n",
            'strong', 'b' => self::wrap('**', $inner()),
            'em', 'i' => self::wrap('*', $inner()),
            's', 'del' => self::wrap('~~', $inner()),
            'h1', 'h2', 'h3' => "\n\n".str_repeat('#', (int) $tag[1]).' '.$inner()."\n\n",
            'blockquote' => "\n\n".preg_replace('/^/m', '> ', $inner())."\n\n",
            'ul', 'ol' => "\n\n".self::listItems($node, $tag === 'ol')."\n\n",
            'li' => "\n- ".$inner()."\n",
            'a' => preg_match('~^https?://~i', $node->getAttribute('href')) ? '['.$inner().']('.$node->getAttribute('href').')' : $inner(),
            'pre' => "\n\n```\n".trim($node->textContent)."\n```\n\n",
            'code' => self::wrap('`', $node->textContent),
            default => self::children($node),
        };
    }

    private static function listItems(DOMElement $list, bool $ordered): string
    {
        $lines = [];
        $number = 1;
        foreach ($list->childNodes as $child) {
            if ($child instanceof DOMElement && strtolower($child->tagName) === 'li') {
                $text = trim((string) preg_replace('/\s*\n\s*/', ' ', self::children($child)));
                $lines[] = ($ordered ? ($number++).'. ' : '- ').$text;
            }
        }

        return implode("\n", $lines);
    }

    private static function wrap(string $marker, string $text): string
    {
        return trim($text) === '' ? $text : $marker.trim($text).$marker;
    }
}
