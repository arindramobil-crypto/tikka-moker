<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    /** Tag yang diizinkan beserta atribut yang boleh dipertahankan. */
    private const ALLOWED = [
        'p' => [], 'br' => [], 'b' => [], 'strong' => [], 'i' => [], 'em' => [],
        'u' => [], 's' => [], 'strike' => [], 'h2' => [], 'h3' => [], 'ul' => [],
        'ol' => [], 'li' => [], 'blockquote' => [], 'hr' => [], 'div' => [],
        'span' => ['style'], 'font' => ['color'], 'a' => ['href'],
    ];

    /**
     * Bersihkan HTML dari script, event handler (onclick, dll), dan URL berbahaya.
     */
    public static function clean(?string $html): string
    {
        $html = (string) $html;
        if (trim($html) === '') {
            return '';
        }

        if (! class_exists(DOMDocument::class)) {
            return strip_tags($html, '<p><br><b><strong><i><em><u><s><h2><h3><ul><ol><li><blockquote><hr>');
        }

        try {
            $previous = libxml_use_internal_errors(true);
            $doc = new DOMDocument('1.0', 'UTF-8');
            $doc->loadHTML(
                '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body>' . $html . '</body></html>',
                LIBXML_NOERROR | LIBXML_NOWARNING
            );
            libxml_clear_errors();
            libxml_use_internal_errors($previous);

            $body = $doc->getElementsByTagName('body')->item(0);
            if (! $body) {
                return nl2br(e(strip_tags($html)));
            }

            self::sanitizeNode($body);

            $out = '';
            foreach ($body->childNodes as $child) {
                $out .= $doc->saveHTML($child);
            }

            return $out;
        } catch (\Throwable) {
            return nl2br(e(strip_tags($html)));
        }
    }

    private static function sanitizeNode(DOMNode $node): void
    {
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);

                if (! array_key_exists($tag, self::ALLOWED)) {
                    // Hapus total elemen berbahaya beserta isinya
                    if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'link', 'meta', 'form', 'svg', 'math'], true)) {
                        $node->removeChild($child);
                        continue;
                    }
                    // Tag tidak dikenal: pertahankan isi teksnya saja
                    self::sanitizeNode($child);
                    while ($child->firstChild) {
                        $node->insertBefore($child->firstChild, $child);
                    }
                    $node->removeChild($child);
                    continue;
                }

                self::cleanAttributes($child, $tag);
                self::sanitizeNode($child);
            } elseif ($child->nodeType === XML_COMMENT_NODE) {
                $node->removeChild($child);
            }
        }
    }

    private static function cleanAttributes(DOMElement $el, string $tag): void
    {
        $allowedAttrs = self::ALLOWED[$tag];
        $remove = [];

        foreach ($el->attributes as $attr) {
            $name = strtolower($attr->name);
            if (! in_array($name, $allowedAttrs, true)) {
                $remove[] = $attr->name;
            }
        }
        foreach ($remove as $name) {
            $el->removeAttribute($name);
        }

        if ($tag === 'a') {
            $href = trim($el->getAttribute('href'));
            if (! preg_match('#^(https?://|mailto:|tel:)#i', $href)) {
                $el->removeAttribute('href');
            } else {
                $el->setAttribute('target', '_blank');
                $el->setAttribute('rel', 'noopener noreferrer nofollow');
            }
        }

        if ($tag === 'font') {
            $color = trim($el->getAttribute('color'));
            if (! preg_match('/^#[0-9a-f]{3,8}$|^[a-z]+$|^rgb\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*\)$/i', $color)) {
                $el->removeAttribute('color');
            }
        }

        if ($tag === 'span' && $el->hasAttribute('style')) {
            $style = $el->getAttribute('style');
            if (preg_match('/(?:^|;)\s*color\s*:\s*(#[0-9a-f]{3,8}|rgb\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*\))\s*;?\s*$/i', $style, $m)) {
                $el->setAttribute('style', 'color: ' . $m[1]);
            } else {
                $el->removeAttribute('style');
            }
        }
    }
}
