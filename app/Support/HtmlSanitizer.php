<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    /** @var array<int, string> */
    protected const ALLOWED_TAGS = [
        'p', 'br', 'h2', 'h3', 'h4', 'strong', 'b', 'em', 'i', 'u',
        'ul', 'ol', 'li', 'blockquote', 'a', 'img',
        'table', 'thead', 'tbody', 'tr', 'th', 'td',
        'figure', 'figcaption', 'hr',
    ];

    /** @var array<int, string> */
    protected const STRIP_WITH_CONTENT = [
        'script', 'style', 'iframe', 'object', 'embed', 'form', 'noscript', 'svg', 'math',
    ];

    public static function clean(string $html): string
    {
        // Hapus komentar blok WordPress dan shortcode sebelum diparsing.
        $cleaned = preg_replace('/<!--.*?-->/s', '', $html) ?? $html;
        $cleaned = preg_replace('/\[\/?[a-zA-Z0-9_-]+(?:\s[^\]]*)?\]/', '', $cleaned) ?? $cleaned;
        $cleaned = trim($cleaned);

        if ($cleaned === '') {
            return '';
        }

        $previous = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $wrapped = '<?xml encoding="UTF-8"><div id="__root">'.$cleaned.'</div>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NOERROR);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $dom->getElementById('__root');
        if (! $root) {
            return '';
        }

        self::sanitizeChildren($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        // Rapikan paragraf kosong sisa editor Gutenberg.
        $output = preg_replace('/<p>\s*(?:&nbsp;|\x{00a0})?\s*<\/p>/iu', '', $output) ?? $output;

        return trim($output);
    }

    public static function excerpt(string $html, int $limit = 160): string
    {
        $text = strip_tags(html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $text = trim(preg_replace('/\s+/', ' ', $text) ?? $text);

        if ($text === '') {
            return '';
        }

        if (mb_strlen($text) <= $limit) {
            return $text;
        }

        $truncated = mb_substr($text, 0, $limit);
        $lastSpace = mb_strrpos($truncated, ' ');

        return rtrim($lastSpace !== false ? mb_substr($truncated, 0, $lastSpace) : $truncated, '.,;: ').'…';
    }

    protected static function sanitizeChildren(DOMNode $parent): void
    {
        $children = iterator_to_array($parent->childNodes);

        foreach ($children as $node) {
            if ($node->nodeType === XML_COMMENT_NODE) {
                $parent->removeChild($node);

                continue;
            }

            if (! $node instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($node->tagName);

            if (in_array($tag, self::STRIP_WITH_CONTENT, true)) {
                $parent->removeChild($node);

                continue;
            }

            self::sanitizeChildren($node);

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                while ($node->firstChild) {
                    $parent->insertBefore($node->firstChild, $node);
                }
                $parent->removeChild($node);

                continue;
            }

            self::sanitizeAttributes($node, $tag);
        }
    }

    protected static function sanitizeAttributes(DOMElement $element, string $tag): void
    {
        $kept = [];

        if ($tag === 'a') {
            $href = self::sanitizeUrl($element->getAttribute('href'));
            if ($href !== null) {
                $kept['href'] = $href;
                if (self::isExternalUrl($href)) {
                    $kept['target'] = '_blank';
                    $kept['rel'] = 'noopener noreferrer';
                }
            }
        } elseif ($tag === 'img') {
            $src = self::sanitizeUrl($element->getAttribute('src'));
            if ($src === null) {
                $element->parentNode?->removeChild($element);

                return;
            }
            $kept['src'] = $src;
            $kept['alt'] = trim($element->getAttribute('alt'));
            $kept['loading'] = 'lazy';
            foreach (['width', 'height'] as $dimension) {
                $value = (int) $element->getAttribute($dimension);
                if ($value > 0 && $value <= 4000) {
                    $kept[$dimension] = (string) $value;
                }
            }
        }

        while ($element->attributes->length > 0) {
            $element->removeAttributeNode($element->attributes->item(0));
        }

        foreach ($kept as $name => $value) {
            $element->setAttribute($name, $value);
        }
    }

    protected static function sanitizeUrl(string $url): ?string
    {
        $trimmed = trim($url);
        if ($trimmed === '') {
            return null;
        }

        if (str_starts_with($trimmed, '/') && ! str_starts_with($trimmed, '//')) {
            return $trimmed;
        }

        if (str_starts_with($trimmed, '#')) {
            return $trimmed;
        }

        $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));
        if (! in_array($scheme, ['https', 'http'], true)) {
            return null;
        }

        return $trimmed;
    }

    protected static function isExternalUrl(string $url): bool
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        if ($host === '') {
            return false;
        }

        $appHost = strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));

        return $appHost === '' || $host !== $appHost;
    }
}
