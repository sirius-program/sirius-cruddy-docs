<?php

declare(strict_types=1);

use App\Documentation;
use Composer\InstalledVersions;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

test('documentation pages are public and render Sirius UI', function (string $path, string $lead): void {
    $this->get($path)
        ->assertOk()
        ->assertSee($lead);
})->with([
    ['/getting-started/introduction', 'Get to know the core concepts behind Sirius Cruddy.'],
    ['/getting-started/installation', 'Prepare a Laravel application for Livewire CRUD generation.'],
    ['/getting-started/architecture', 'Clear responsibilities in every layer.'],
]);

test('the homepage links to the quick start', function (): void {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Your models.')
        ->assertSee('make:crud --check')
        ->assertSee('Generate Livewire scaffolds')
        ->assertSee(route('preparation.quick-start'))
        ->assertDontSee('/demos/');
});

it('renders each navigation entry with matching breadcrumbs and working section anchors', function (): void {
    $menu = $this->get(route('started.introduction'))->assertOk();
    foreach (Documentation::GROUPS as $section => $group) {
        foreach ($group['pages'] as $slug => $page) {
            $url = route($section . '.' . $slug);
            $menu->assertSee('href="' . $url . '"', false);
            $response = $this->get($url)->assertOk()
                ->assertSeeInOrder(['aria-label="Breadcrumb"', $group['label'], $page['title'], '<h1>' . $page['title'] . '</h1>'], false);
            preg_match_all('/href="#([^"]+)"/', $response->getContent(), $links);
            foreach (array_unique($links[1]) as $anchor) {
                $response->assertSee('id="' . $anchor . '"', false);
            }

            if (isset($page['legacy'])) {
                $this->get('/docs/guides/' . $page['legacy'])->assertStatus(301)->assertRedirect($url);
            }
        }
    }
    $this->get('/docs/guides/private')->assertNotFound();
});

it('connects the book tutorial to the generated tests', function (): void {
    $this->get('/preparation/quick-start')->assertOk()
        ->assertSee('data-copy-code', false)
        ->assertSee('php artisan make:crud --model=Book --export=crud/book.json')
        ->assertSee(route('verification.testing'));
});

it('does not expose the retired catalog or its endpoints', function (): void {
    foreach (['pages', 'pages/create', 'pages/1', 'pages/1/edit', 'dialogs', 'shelves'] as $path) {
        $this->get('/demos/' . $path)->assertNotFound();
    }

    foreach (['pages', 'dialogs'] as $layout) {
        $this->post('/demos/' . $layout . '/reset')->assertNotFound();
    }
});

it('displays the full project license', function (): void {
    $response = $this->get('/getting-started/license')->assertOk();
    foreach (file(base_path('LICENSE.md'), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $response->assertSee($line);
    }
});

it('renders the installed package and documentation changelogs in separate tabs offline', function (): void {
    Http::preventStrayRequests();
    expect(InstalledVersions::isInstalled('sirius/cruddy', false))->toBeTrue();
    $package = InstalledVersions::getInstallPath('sirius/cruddy');
    $files = File::partialMock();
    $files->shouldReceive('get')->with($package . '/CHANGELOG.md')->andReturn("# Changelog\n\n## Cruddy changes\n\n- **Updated**\n\n<script>alert(1)</script>");
    $files->shouldReceive('get')->with(base_path('CHANGELOG.md'))->andReturn("# Changelog\n\n## Guide changes");
    $this->get(route('started.changelog'))->assertOk()->assertSeeInOrder([
        'data-changelog="package"', '<h3>Cruddy changes</h3>', '<strong>Updated</strong>',
        'data-changelog="documentation"', '<h3>Guide changes</h3>',
    ], false)->assertDontSee('<script>alert(1)</script>', false);
    Http::assertNothingSent();
});

it('keeps the documentation changelog available offline when the package file is missing', function (): void {
    Http::preventStrayRequests();
    $package = InstalledVersions::getInstallPath('sirius/cruddy');
    $files = File::partialMock();
    $files->shouldReceive('isFile')->with($package . '/CHANGELOG.md')->andReturnFalse();

    $this->get(route('started.changelog'))->assertOk()->assertSee('Package release notes are currently unavailable.')
        ->assertDontSee('Documentation updates are currently unavailable.');
    Http::assertNothingSent();
});
