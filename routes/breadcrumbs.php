<?php

declare(strict_types=1);

use App\Documentation;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

Breadcrumbs::for('home', function (BreadcrumbTrail $trail): void {
    $trail->push('Home', route('home'));
});

foreach (Documentation::GROUPS as $section => $group) {
    Breadcrumbs::for($section, function (BreadcrumbTrail $trail) use ($group): void {
        $trail->parent('home');
        $trail->push($group['label']);
    });

    foreach ($group['pages'] as $slug => $page) {
        $name = $section . '.' . $slug;
        Breadcrumbs::for($name, function (BreadcrumbTrail $trail) use ($section, $page, $name): void {
            $trail->parent($section);
            $trail->push($page['title'], route($name));
        });
    }
}

foreach (['pages' => 'Pages demo', 'dialogs' => 'Dialogs demo'] as $layout => $label) {
    Breadcrumbs::for('demo.' . $layout . '.index', function (BreadcrumbTrail $trail) use ($layout, $label): void {
        $trail->parent('home');
        $trail->push($label, route('demo.' . $layout . '.index'));
    });
}
foreach (['create' => 'Create book', 'show' => 'Book details', 'edit' => 'Edit book'] as $page => $label) {
    Breadcrumbs::for('demo.pages.' . $page, function (BreadcrumbTrail $trail) use ($label): void {
        $trail->parent('demo.pages.index');
        $trail->push($label);
    });
}
