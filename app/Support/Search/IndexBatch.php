<?php

declare(strict_types=1);

namespace App\Support\Search;

use Illuminate\Bus\Batch;
use Illuminate\Support\Facades\DB;
use Throwable;

final readonly class IndexBatch
{
    public const string NAME = 'Documentation search';

    /** @param list<string> $routes */
    public function __construct(private array $routes) {}

    public static function isCurrent(Batch $batch): bool
    {
        // SQLite insertion order distinguishes batches even when created in the same second.
        $latest = DB::connection('sqlite')->table(config('queue.batching.table'))
            ->where('name', self::NAME)
            ->orderByDesc('rowid')
            ->first(['id', 'cancelled_at']);

        return $latest?->id === $batch->id && $latest->cancelled_at === null;
    }

    public function __invoke(Batch $batch): void
    {
        if ($batch->pendingJobs !== 0 || $batch->failedJobIds !== [] || $batch->cancelled()) {
            return;
        }

        $database = DB::connection('sqlite');
        try {
            $database->transaction(function () use ($batch, $database): void {
                if (self::isCurrent($batch)) {
                    $database->table('docs_search')
                        ->whereNull('route')
                        ->orWhereNotIn('route', $this->routes)
                        ->delete();
                }
            }, 3);
        } catch (Throwable $exception) {
            // Laravel reports callback exceptions without marking the batch as failed.
            $batch->cancel($exception);
            throw $exception;
        }
    }
}
