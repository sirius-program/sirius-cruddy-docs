<?php

declare(strict_types=1);

use App\Documentation;
use App\Http\Controllers\DemoLibraryController;
use App\Http\Middleware\OpenDemoLibrary;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::redirect('/docs', '/getting-started/introduction')->name('docs');

foreach (Documentation::GROUPS as $section => $group) {
    foreach ($group['pages'] as $slug => $page) {
        $path = '/' . $group['prefix'] . '/' . $slug;
        $name = $section . '.' . $slug;
        Route::view($path, $page['view'])->name($name);

        if (isset($page['legacy'])) {
            Route::permanentRedirect('/docs/guides/' . $page['legacy'], $path);
        }
    }
}

Route::middleware(OpenDemoLibrary::class)->group(__DIR__ . '/demos.php');
Route::get('/demos/shelves', [DemoLibraryController::class, 'shelves'])->name('demo.shelves');
Route::post('/demos/{layout}/reset', [DemoLibraryController::class, 'reset'])
    ->whereIn('layout', ['pages', 'dialogs'])->middleware('throttle:30,1')->name('demo.reset');
