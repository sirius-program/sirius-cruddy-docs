<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Documentation;
use App\Jobs\IndexDocumentationPage;
use App\Support\Search\IndexBatch;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

final class IndexDocumentation extends Command
{
    protected $signature = 'docs:index {--wait : Process this batch on its own queue before returning}';

    protected $description = 'Queue one search indexing job per documentation page';

    public function handle(): int
    {
        $step = 'Check PHP SQLite FTS5 support';

        try {
            $database = DB::connection('sqlite');
            $database->selectOne('SELECT fts5(?)', [null]);

            $step = 'Prepare the search index (run php artisan migrate first)';
            $database->select('SELECT route FROM docs_search LIMIT 0');
            $queue = $this->option('wait') ? 'docs-index-' . Str::uuid() : null;
            $jobs = [];

            foreach (Documentation::GROUPS as $group => $details) {
                foreach (array_keys($details['pages']) as $slug) {
                    $jobs[] = new IndexDocumentationPage($group . '.' . $slug);
                }
            }

            $step = 'Dispatch the documentation indexing batch';
            $pending = Bus::batch($jobs)
                ->name(IndexBatch::NAME)
                ->allowFailures()
                ->then(new IndexBatch(array_column($jobs, 'route')));

            if ($queue !== null) {
                $pending->onQueue($queue);
            }

            // Workers should only see a newer database batch once all its jobs are queued.
            $batch = $database->transaction($pending->dispatch(...));

            $this->info(sprintf('Queued %d pages in batch %s.', count($jobs), $batch->id));
            if ($queue === null && !$batch->finished()) {
                $this->line('Run composer dev or php artisan queue:work if no worker is running.');

                return self::SUCCESS;
            }

            $step = 'Process the indexing batch ' . $batch->id;
            if ($queue !== null && !$batch->finished()) {
                $this->call('queue:work', [
                    '--queue'           => $queue,
                    '--stop-when-empty' => true,
                    '--sleep'           => 0,
                    '--force'           => true,
                    '--max-time'        => 240,
                ]);
            }

            $result = $batch->fresh();
            if (!$result || !$result->finished() || $result->cancelled() || $result->hasFailures()) {
                throw new RuntimeException('Batch incomplete or cancelled. Check php artisan queue:failed and rerun docs:index.');
            }

            $this->info(sprintf('Indexed %d pages and %d destinations.', count($jobs), $database->table('docs_search')->count()));

            return self::SUCCESS;
        } catch (Throwable $exception) {
            $this->error($step . ' failed. ' . $exception->getMessage());

            return self::FAILURE;
        }
    }
}
