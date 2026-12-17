<?php

declare(strict_types=1);

use App\Documentation;
use App\Livewire\DocumentationSearch;
use App\Support\Search\ArticleExtractor;
use App\Support\Search\SearchIndex;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('publishes each page on completion and removes obsolete routes only after all jobs succeed', function (): void {
    config()->set('queue.default', 'database');

    DB::table('docs_search')->insert([
        ['route' => 'removed.guide', 'path' => '/obsolete'],
        ['route' => 'started.installation', 'path' => '/old-url#removed-heading'],
        ['route' => 'started.introduction', 'path' => '/previous'],
    ]);

    $this->artisan('docs:index')->assertSuccessful();

    $routes = [];
    foreach (Documentation::GROUPS as $group => $details) {
        foreach (array_keys($details['pages']) as $slug) {
            $routes[] = $group . '.' . $slug;
        }
    }

    $queue = Queue::connection('database');
    expect($queue->size())->toBe(count($routes))
        ->and(DB::table('job_batches')->sole()->total_jobs)->toBe(count($routes));

    $last = $queue->pop();
    while ($job = $queue->pop()) {
        $job->fire();
    }

    expect(DB::table('docs_search')->pluck('path'))
        ->toContain('/previous', '/obsolete', '/getting-started/installation#publish-configuration')
        ->not->toContain('/old-url#removed-heading');

    expect(DB::table('docs_search')->where('route', 'started.changelog')->pluck('path'))
        ->toContain('/getting-started/changelog?tab=package#release-notes', '/getting-started/changelog?tab=documentation#release-notes');

    $last->fire();
    expect(DB::table('job_batches')->sole()->pending_jobs)->toBe(0);

    $paths = DB::table('docs_search')->pluck('path');
    expect($paths)->not->toContain('/previous', '/obsolete');

    foreach ($routes as $route) {
        expect($paths)->toContain(route($route, absolute: false));
    }
});

it('keeps a failed page and obsolete routes while other pages finish and permits a page retry', function (): void {
    config()->set('queue.default', 'database');

    DB::table('docs_search')->insert([
        ['route' => 'started.installation', 'path' => '/previous'],
        ['route' => 'removed.guide', 'path' => '/obsolete'],
    ]);

    $queue = Queue::connection('database');
    $this->artisan('docs:index')->assertSuccessful();
    $queue->pop()->fire();

    $failed = $queue->pop();
    $failed->fail(new RuntimeException('Page rendering failed'));

    while ($job = $queue->pop()) {
        $job->fire();
    }

    expect(DB::table('docs_search')->pluck('path'))
        ->toContain('/previous', '/obsolete', '/getting-started/introduction', '/getting-started/architecture')
        ->not->toContain('/getting-started/installation');

    $queue->pushRaw($failed->getRawBody());
    $queue->pop()->fire();

    expect(DB::table('docs_search')->pluck('path'))
        ->toContain('/getting-started/installation')
        ->not->toContain('/previous', '/obsolete');
});

it('prevents a superseded batch from writing pages or pruning routes', function (): void {
    config()->set('queue.default', 'database');

    $queue = Queue::connection('database');

    $this->artisan('docs:index')->assertSuccessful();

    $stale = $queue->pop();
    while ($job = $queue->pop()) {
        $job->fire();
    }

    $this->artisan('docs:index')->assertSuccessful();
    DB::table('docs_search')->insert(['path' => '/obsolete', 'route' => 'removed.guide']);

    $stale->fire();

    expect(DB::table('docs_search')->pluck('path'))
        ->toContain('/obsolete')
        ->not->toContain('/getting-started/introduction');

    expect(DB::table('job_batches')->whereNotNull('cancelled_at')->count())->toBe(1);
});

it('indexes each registered page offline and removes stale destinations on rebuild', function (): void {
    Http::preventStrayRequests();

    $this->artisan('docs:index')->assertSuccessful();
    $index = DB::table('docs_search');
    $paths = $index->pluck('path');

    foreach (Documentation::GROUPS as $section => $group) {
        foreach ($group['pages'] as $slug => $page) {
            expect($paths)->toContain(route($section . '.' . $slug, absolute: false));
        }
    }

    expect($paths)->not->toContain('/', '/docs')
        ->toContain('/getting-started/changelog?tab=package#release-notes',
            '/getting-started/changelog?tab=documentation#release-notes',
            '/getting-started/license#license-text');

    expect($paths->unique())->toHaveCount($paths->count());

    $index->insert(['path' => '/obsolete', 'title' => 'Obsolete']);
    $this->artisan('docs:index')->assertSuccessful();
    expect($index->pluck('path')->all())->toBe($paths->all());

    Http::assertNothingSent();
});

it('extracts article text and examples without controls and rejects ambiguous destinations', function (): void {
    $html = <<<'HTML'
        <aside>Sidebar</aside>
        <article class="docs-content">
            <h1>Guide</h1>
            <p>Résumé</p>
            <h2 id="install">Install</h2>
            <div class="cruddy-docs-code-header">Shell<button>Copy</button></div>
            <pre><code>php artisan make:crud</code></pre>
            <p>Enable <code>SoftDeletes</code>.</p>
            <div class="doc-next">Next</div>
        </article>
        <footer>Footer</footer>
        HTML;

    $extractor = new ArticleExtractor;

    $rows = $extractor->extract($html, 'Group', 'Guide', '/guide');
    expect($rows[0]['body'])->toBe('Résumé')
        ->and($rows[1]['body'])->toBe('Enable SoftDeletes.')
        ->and($rows[1]['examples'])->toBe('php artisan make:crud SoftDeletes')
        ->and($rows[1]['aliases'])->toBe('Soft Deletes');

    $broken = str_replace('</article>', '<h2 id="install">Duplicate</h2></article>', $html);
    expect(fn (): array => $extractor->extract($broken, 'Group', 'Guide', '/guide'))->toThrow(RuntimeException::class);
});

it('rolls back a failed page write and keeps its previous content searchable', function (): void {
    config()->set('queue.default', 'database');

    DB::table('docs_search')->insert(['route' => 'started.introduction', 'path' => '/previous', 'title' => 'Earlier']);

    $this->artisan('docs:index')->assertSuccessful();

    DB::connection()->beforeExecuting(function (string $sql): void {
        if (str_starts_with($sql, 'insert into "docs_search"')) {
            throw new RuntimeException('Simulated write failure');
        }
    });

    $job = Queue::connection('database')->pop();

    expect(fn () => $job->fire())->toThrow(RuntimeException::class, 'Simulated write failure');
    expect(app(SearchIndex::class)->search('earlier')['results'][0]->path)->toBe('/previous');
});

it('matches technical keywords and prefixes, bounds results and suggests only on a miss', function (): void {
    $this->artisan('docs:index')->assertSuccessful();

    $search = app(SearchIndex::class);

    foreach ([
        'InStaL'                => '/getting-started/installation',
        'publish configuration' => '/getting-started/installation#publish-configuration',
        '--import'              => '/generation/saved-configurations#import',
        'DefaultForm'           => '/customization/shared-traits#scope',
        'sirius-cruddy-stubs'   => '/customization/stubs#publish',
    ] as $query => $destination) {
        $response = $search->search($query);
        expect($response['results'][0]->path)->toBe($destination)
            ->and($response['suggestion'])->toBeNull();
    }

    expect($search->search('make:crud')['results'][0]->excerpt)->toContain("\x01make\x02:\x01crud\x02")
        ->and(array_column($search->search('soft delete')['results'], 'path'))->toContain('/preparation/models#writes')
        ->and($search->search('the')['results'])->toHaveCount(10)
        ->and($search->search('instalation')['suggestion'])->toBe('installation')
        ->and($search->search('--instalation')['suggestion'])->toBeNull();

    expect($search->search('"" OR * NOT ('))->toEqual($search->search('OR NOT'));
    foreach (['*"', 'x', 'docs_search:zzz'] as $query) {
        expect($search->search($query)['results'])->toBe([]);
    }
});

it('ranks exact titles before headings, partial titles, code and prose', function (): void {
    foreach (['body', 'examples', 'title', 'heading', 'title'] as $id => $field) {
        DB::table('docs_search')->insert(['path' => '/' . $id, $field => $id === 2 ? 'Usage guide' : 'Usage']);
    }

    $response = app(SearchIndex::class)->search('Usage');
    expect(array_column($response['results'], 'path'))->toBe(['/4', '/3', '/2', '/1', '/0']);
});

it('keeps search isolated from page rendering when the index is unavailable', function (): void {
    DB::statement('DROP TABLE docs_search');
    $this->get('/getting-started/installation')->assertOk();
    Livewire::test(DocumentationSearch::class)->call('search', 'install')->assertReturned(null);
});
