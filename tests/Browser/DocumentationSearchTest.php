<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Vite;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Vite::useHotFile(__DIR__ . '/.unused-vite-hot');
});

it('opens a search result with the keyboard and revisits the section without a reload', function (): void {
    $this->artisan('docs:index')->assertSuccessful();
    $page = visit('/')->resize(1440, 900);
    $page->script('window.startedOnHome = true');
    $page->keys('.docs-search-trigger', 'Control+k')->assertVisible('#docs-query:focus')
        ->assertSeeIn('#docs-search', 'Quick links')
        ->fill('#docs-query', 'publish configuration')
        ->assertSeeIn('#docs-search', 'Searching…')
        ->assertSeeIn('#docs-option-0', 'Publish configuration')
        ->assertVisible('#docs-option-0 .docs-search-excerpt .docs-match')
        ->screenshot(filename: 'search-results')
        ->keys('#docs-query', 'Enter')
        ->assertVisible('#publish-configuration:focus')
        ->assertFragmentIs('publish-configuration')
        ->click('.docs-search-trigger')
        ->assertSeeIn('#docs-results', 'publish configuration')
        ->click('#docs-option-0')
        ->assertSeeIn('#docs-option-0', 'Publish configuration')
        ->click('#docs-option-0')
        ->assertVisible('#publish-configuration:focus')
        ->click('.docs-search-trigger')
        ->click('button:has-text("Clear history")')
        ->assertSeeIn('#docs-option-0', 'Installation')
        ->keys('#docs-query', ['ArrowDown', 'ArrowUp', 'Escape'])
        ->assertVisible('.docs-search-trigger:focus')
        ->assertNoJavaScriptErrors();

    expect($page->script('window.startedOnHome'))->toBeTrue();
});

it('suggests a spelling and opens documentation release notes on mobile', function (): void {
    $this->artisan('docs:index')->assertSuccessful();
    $page = visit('/getting-started/installation')->resize(375, 812);
    $page->click('[data-theme-toggle]')->click('.docs-search-trigger')
        ->fill('#docs-query', 'instalation')
        ->assertSeeIn('#docs-search', 'Did you mean')
        ->click('#docs-search button:has-text("installation")')
        ->assertSeeIn('#docs-option-0 .docs-match', 'Installation')
        ->fill('#docs-query', 'documentation release notes')
        ->assertSeeIn('#docs-option-0', 'Documentation release notes')
        ->screenshot(filename: 'search-mobile')
        ->click('#docs-option-0')
        ->assertVisible('[data-changelog="documentation"]')
        ->assertVisible('#release-notes:focus')
        ->refresh()->assertVisible('[data-changelog="documentation"]')
        ->assertNoJavaScriptErrors();
});

it('keeps quick links available before the first deployment rebuild', function (): void {
    $page = visit('/');
    $page->click('.docs-search-trigger')->fill('#docs-query', 'Installation')
        ->assertSeeIn('#docs-search', 'Search is temporarily unavailable')
        ->fill('#docs-query', '')->keys('#docs-query', ['ArrowDown', 'Enter'])
        ->assertPathIs('/generation/make-crud')->assertNoJavaScriptErrors();
});

it('treats highlighted code as text and closes a populated search on the first Escape', function (): void {
    DB::table('docs_search')->insert([
        'path'     => '/getting-started/introduction',
        'category' => 'Getting Started',
        'page'     => 'Introduction',
        'title'    => 'Introduction',
        'examples' => '<img src="example" onerror="window.executed = true">',
    ]);

    $page = visit('/');
    $page->click('.docs-search-trigger')
        ->fill('#docs-query', 'z')->assertSeeIn('#docs-search', 'Enter at least two characters.')
        ->fill('#docs-query', 'zzzzz')->assertSeeIn('#docs-search', 'No results found.')
        ->fill('#docs-query', 'example')
        ->assertSeeIn('#docs-option-0 .docs-search-excerpt', '<img src="example"')
        ->assertNotPresent('#docs-results img')
        ->keys('#docs-query', 'Escape')->assertVisible('.docs-search-trigger:focus')
        ->assertNoJavaScriptErrors();
});
