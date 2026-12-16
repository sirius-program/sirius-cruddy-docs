<?php

declare(strict_types=1);

use App\Documentation;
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
