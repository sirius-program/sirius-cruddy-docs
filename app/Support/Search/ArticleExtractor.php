<?php

declare(strict_types=1);

namespace App\Support\Search;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;
use Illuminate\Support\Str;
use RuntimeException;

final class ArticleExtractor
{
    /** @return list<array<string, string>> */
    public function extract(string $html, string $category, string $page, string $path): array
    {
        $document = new DOMDocument;
        $document->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($document);
        $articles = $xpath->query('//article[contains(concat(" ", normalize-space(@class), " "), " docs-content ")]');
        $article = $articles === false ? null : $articles->item(0);
        if (!$article instanceof DOMElement || $article->getElementsByTagName('h1')->length !== 1) {
            throw new RuntimeException('Expected a documentation article with one page heading.');
        }

        $ignored = './/button | .//script | .//style | .//nav | .//footer | .//h1 | .//*[contains(@class, "eyebrow") or contains(@class, "doc-next") or contains(@class, "cruddy-docs-code-header")]';
        foreach ($xpath->query($ignored, $article) ?: [] as $element) {
            if ($element instanceof DOMElement) {
                $element->parentNode?->removeChild($element);
            }
        }

        $sections = [$path => $this->section($page, '')];
        $current = $path;
        foreach ($article->childNodes as $node) {
            if ($node instanceof DOMElement && $node->tagName === 'h2') {
                $anchor = $node->getAttribute('id');
                $current = $path . '#' . $anchor;
                if ($anchor === '' || isset($sections[$current])) {
                    throw new RuntimeException('Each section needs a unique anchor.');
                }

                $sections[$current] = $this->section('', trim($node->textContent));

                continue;
            }

            $panels = $xpath->query('.//*[@data-changelog]', $node);
            if ($panels !== false && $panels->length > 0) {
                $heading = $sections[$current]['heading'];
                unset($sections[$current]);
                foreach ($panels as $panel) {
                    if ($panel instanceof DOMElement) {
                        $tab = $panel->getAttribute('data-changelog');
                        $destination = $path . '?tab=' . rawurlencode($tab) . Str::after($current, $path);
                        $sections[$destination] = $this->section('', ucfirst($tab) . ' ' . Str::lower($heading));
                        $this->append($sections[$destination], $panel);
                    }
                }

                continue;
            }

            if (isset($sections[$current])) {
                $this->append($sections[$current], $node);
            }
        }

        $rows = [];
        foreach ($sections as $destination => $section) {
            preg_match_all('/\b[\p{L}\d]*\p{Ll}\p{Lu}[\p{L}\d]*\b/u', implode(' ', $section), $matches);
            $aliases = Str::replaceMatches('/(?<=\p{Ll})(?=\p{Lu})/u', ' ', implode(' ', array_unique($matches[0])));
            $rows[] = [
                ...array_map(Str::squish(...), $section),
                'aliases'  => $aliases,
                'path'     => $destination,
                'category' => $category,
                'page'     => $page,
            ];
        }

        return $rows;
    }

    /** @return array<string, string> */
    private function section(string $title, string $heading): array
    {
        return ['title' => $title, 'heading' => $heading, 'examples' => '', 'body' => ''];
    }

    /** @param array<string, string> $section */
    private function append(array &$section, DOMNode $node): void
    {
        if ($node->nodeName === 'code' || $node->nodeName === 'pre') {
            $section['examples'] .= ' ' . $node->textContent;
            if ($node->nodeName === 'code') {
                $section['body'] .= $node->textContent;
            }
        } elseif ($node->nodeType === XML_TEXT_NODE) {
            $section['body'] .= $node->textContent;
        } else {
            foreach ($node->childNodes as $child) {
                $this->append($section, $child);
            }
            if (in_array($node->nodeName, ['p', 'div', 'li', 'td', 'th', 'tr', 'h3', 'dt', 'dd'], true)) {
                $section['body'] .= ' ';
            }
        }
    }
}
