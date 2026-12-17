<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Documentation;
use App\Support\Search\ArticleExtractor;
use App\Support\Search\IndexBatch;
use Illuminate\Bus\Batchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

final class IndexDocumentationPage implements ShouldQueue
{
    use Batchable;
    use Queueable;

    public int $tries = 1;

    public function __construct(public readonly string $route) {}

    public function displayName(): string
    {
        return self::class . ' (' . $this->route . ')';
    }

    public function handle(ArticleExtractor $extractor): void
    {
        $batch = $this->batch();
        if (!$batch || $batch->finished() || $batch->cancelled()) {
            return;
        }

        if (!IndexBatch::isCurrent($batch)) {
            $batch->cancel();

            return;
        }

        [$section, $slug] = explode('.', $this->route, 2);
        $group = Documentation::GROUPS[$section];
        $page = $group['pages'][$slug];
        $rows = $extractor->extract(
            view($page['view'])->render(),
            $group['label'],
            $page['title'],
            route($this->route, absolute: false),
        );

        $database = DB::connection('sqlite');
        $database->transaction(function () use ($database, $batch, $rows): void {
            // Another rebuild may have started while the page rendered.
            if (!IndexBatch::isCurrent($batch)) {
                $batch->cancel();

                return;
            }

            $database->table('docs_search')->where('route', $this->route)->delete();
            foreach (array_chunk($rows, 100) as $chunk) {
                $database->table('docs_search')->insert(array_map(
                    fn (array $row): array => [...$row, 'route' => $this->route],
                    $chunk,
                ));
            }
        }, 3);
    }
}
