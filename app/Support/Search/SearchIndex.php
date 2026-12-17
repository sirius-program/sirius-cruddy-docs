<?php

declare(strict_types=1);

namespace App\Support\Search;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class SearchIndex
{
    /** @return array{results: list<object>, suggestion: ?string}|null */
    public function search(string $query): ?array
    {
        $query = Str::squish(mb_substr($query, 0, 120));
        preg_match_all('/[\p{L}\p{N}]+/u', $query, $matches);
        $terms = array_slice(array_unique($matches[0]), 0, 10);
        if (mb_strlen($query) < 2 || $terms === []) {
            return ['results' => [], 'suggestion' => null];
        }

        $match = implode(' AND ', array_map(static fn (string $word): string => '"' . $word . '"*', $terms));
        // FTS markers delimit plain text segments. The browser never interprets excerpts as HTML.
        $rows = DB::connection('sqlite')->select(<<<'SQL'
            SELECT path, category, page,
                coalesce(highlight(docs_search, 0, char(1), char(2)), '') ||
                coalesce(highlight(docs_search, 1, char(1), char(2)), '') AS label,
                coalesce(snippet(docs_search, 2, char(1), char(2), '…', 18), '') AS sample,
                coalesce(snippet(docs_search, 3, char(1), char(2), '…', 18), '') AS prose,
                coalesce(snippet(docs_search, 4, char(1), char(2), '…', 18), '') AS compound
            FROM docs_search WHERE docs_search MATCH ?
            ORDER BY CASE
                WHEN title = ? COLLATE NOCASE THEN 0
                WHEN heading = ? COLLATE NOCASE THEN 1
                WHEN instr(lower(title), lower(?)) THEN 2
                WHEN instr(label, char(1)) AND ? NOT LIKE '--%' THEN 3
                WHEN instr(lower(examples), lower(?)) THEN 4
                WHEN instr(sample, char(1)) THEN 5
                ELSE 6 END,
                bm25(docs_search, 12, 9, 4, 1, 1), path
            LIMIT 10
            SQL, [$match, $query, $query, $query, $query, $query]);

        if ($rows === [] && !DB::connection('sqlite')->table('docs_search')->exists()) {
            return null;
        }

        $results = [];
        foreach ($rows as $row) {
            $row->excerpt = match (true) {
                str_contains($row->sample, "\x01")   => $row->sample,
                str_contains($row->prose, "\x01")    => $row->prose,
                str_contains($row->compound, "\x01") => $row->compound,
                default                              => $row->prose ?: $row->sample,
            };
            unset($row->sample, $row->prose, $row->compound);
            $results[] = $row;
        }

        return ['results' => $results, 'suggestion' => $results === [] ? $this->suggestion($query) : null];
    }

    private function suggestion(string $query): ?string
    {
        if (!preg_match('/^[A-Za-z]{5,32}$/D', $query)) {
            return null;
        }

        $word = strtolower($query);
        $candidates = DB::connection('sqlite')->table('docs_vocabulary')
            ->whereBetween(DB::raw('length(term)'), [strlen($word) - 1, strlen($word) + 1])
            ->orderByDesc('cnt')->orderBy('term')->pluck('term');

        return $candidates->first(static fn (string $candidate): bool => levenshtein($word, $candidate) === 1);
    }
}
