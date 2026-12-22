<?php
declare(strict_types=1);

final class Content
{
    public static function sanitizeArticleHtml(string $html): string
    {
        $allowed = ['p','br','h2','h3','h4','ul','ol','li','strong','b','em','i','blockquote','pre','code','a','hr','sub','sup'];
        if (!class_exists('DOMDocument')) return nl2br(e(strip_tags($html)));
        $dom = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?><div>'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $root = $dom->getElementsByTagName('div')->item(0);
        if (!$root) return '';
        $walk = function (DOMNode $node) use (&$walk, $allowed): void {
            for ($child = $node->firstChild; $child; ) {
                $next = $child->nextSibling;
                if ($child instanceof DOMElement) {
                    $tag = strtolower($child->tagName);
                    if (!in_array($tag, $allowed, true)) {
                        while ($child->firstChild) $node->insertBefore($child->firstChild, $child);
                        $node->removeChild($child);
                    } else {
                        $href = $tag === 'a' ? trim($child->getAttribute('href')) : '';
                        while ($child->attributes->length) $child->removeAttributeNode($child->attributes->item(0));
                        if ($tag === 'a' && filter_var($href, FILTER_VALIDATE_URL) && in_array(strtolower((string)parse_url($href, PHP_URL_SCHEME)), ['http','https'], true)) {
                            $child->setAttribute('href', $href);
                            $child->setAttribute('rel', 'nofollow noopener noreferrer');
                        }
                        $walk($child);
                    }
                } elseif (!$child instanceof DOMText) {
                    $node->removeChild($child);
                }
                $child = $next;
            }
        };
        $walk($root);
        $result = '';
        foreach ($root->childNodes as $node) $result .= $dom->saveHTML($node);
        return $result;
    }
}
