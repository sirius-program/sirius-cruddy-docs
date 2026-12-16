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
