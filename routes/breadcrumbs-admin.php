<?php

Breadcrumbs::for('admin.home.index', function ($trail) {
    $trail->push(__('sections.home.title'), route('admin.home.index'));
});

Breadcrumbs::forAdmin(\App\Models\User\User::class);

Breadcrumbs::forAdmin(\App\Models\Page::class);
Breadcrumbs::forAdmin(\App\Models\Article::class);
Breadcrumbs::forAdmin(\App\Models\UserRequest::class);
Breadcrumbs::forAdmin(\App\Models\PhotoReport::class);
Breadcrumbs::forAdmin(\App\Models\HousType::class);
Breadcrumbs::forAdmin(\App\Models\RealtyType::class);

Breadcrumbs::for('admin.sliders.home-sliders.edit', function ($trail) {
    $trail->push(__('sections.home.title'), route('admin.home.index'));
    $trail->push(__('sections.sliders.home-sliders.edit'));
});

Breadcrumbs::for('admin.page-components.edit', function ($trail, $slug) {
    $trail->push(__('sections.home.title'), route('admin.home.index'));
    $trail->push(__('sections.page-components.'.$slug.'.edit'));
});
