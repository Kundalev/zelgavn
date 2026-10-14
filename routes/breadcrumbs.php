<?php

use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

Breadcrumbs::for('index', function (BreadcrumbTrail $trail) {
	$trail->push('Главная', env('APP_URL'));
});

Breadcrumbs::for('immovables', function (BreadcrumbTrail $trail) {
	$trail->parent('index');
	$trail->push('Форматы жилья', '/immovables');
});

Breadcrumbs::for('contacts', function (BreadcrumbTrail $trail) {
	$trail->parent('index');
	$trail->push('Контакты', route('index.contacts.index'));
});

Breadcrumbs::for('news.index', function (BreadcrumbTrail $trail) {
	$trail->parent('index');
	$trail->push('Новости', route('index.news.index'));
});

Breadcrumbs::for('news.show', function (BreadcrumbTrail $trail, $article) {
	$trail->parent('news.index');
	$trail->push($article->title, $article->href);
});

Breadcrumbs::for('stories.index', function (BreadcrumbTrail $trail) {
	$trail->parent('index');
	$trail->push('Истории', route('index.stories.index'));
});

Breadcrumbs::for('stories.show', function (BreadcrumbTrail $trail, $article) {
	$trail->parent('stories.index');
	$trail->push($article->title, $article->href);
});

Breadcrumbs::for('finishings.index', function (BreadcrumbTrail $trail) {
	$trail->parent('index');
	$trail->push('Отделки', route('index.finishings.index'));
});

Breadcrumbs::for('finishings.show', function (BreadcrumbTrail $trail, $article) {
	$trail->parent('finishings.index');
	$trail->push($article->title, $article->href);
});


//Breadcrumbs::for('advantages.index', function (BreadcrumbTrail $trail) {
//	$trail->parent('index');
//	$trail->push('Преимущества', route('index.advantages.index'));
//});

Breadcrumbs::for('advantages.show', function (BreadcrumbTrail $trail, $article) {
//	$trail->parent('advantages.index');
	$trail->parent('index');
	$trail->push($article->title, $article->href);
});

Breadcrumbs::for('realty-type.show', function (BreadcrumbTrail $trail, $realtyType) {
	$trail->parent('immovables');
	$trail->push($realtyType->title, $realtyType->href);
});

Breadcrumbs::for('house-type.show', function (BreadcrumbTrail $trail, $houseType) {
	$trail->parent('realty-type.show', $houseType->getRealityType());
	$trail->push($houseType->title, $houseType->href);
});

Breadcrumbs::for('realty.search', function (BreadcrumbTrail $trail) {
	$trail->parent('index');
	$trail->push('Подбор недвижимости', route('index.realty.search.index'));
});

Breadcrumbs::for('apartment-types.show', function (BreadcrumbTrail $trail, $page) {
	$trail->parent('index');
	$trail->push($page->title, $page->href);
});

Breadcrumbs::for('pages.show', function (BreadcrumbTrail $trail, $page) {
	$trail->parent('index');
	$trail->push($page->title, $page->href);
});

Breadcrumbs::for('apartments.show', function (BreadcrumbTrail $trail, $apartment) {
	$trail->parent('index');
	$trail->push('Форматы жилья', '/immovables');
	if($houseType = $apartment->houseType){
		if($realtyType = $houseType->getRealityType()) $trail->push($realtyType->title, $realtyType->href);
		
		$trail->push($houseType->title, $houseType->href);
	}
	if($apartment->floor) $trail->push('План этажа', $apartment->floor->href);
	$trail->push($apartment->title, $apartment->href);
});

Breadcrumbs::for('floors.show', function (BreadcrumbTrail $trail, $floor) {
	$trail->parent('index');
	$trail->push('Форматы жилья', '/immovables');
	if($houseType = $floor->houseType){
		if($realtyType = $houseType->getRealityType()) $trail->push($realtyType->title, $realtyType->href);
		
		$trail->push($houseType->title, $houseType->href);
	}
	$trail->push('Выбор квартиры', $floor->href);
});


Breadcrumbs::for('pages.infrastructure', function (BreadcrumbTrail $trail) {
	$trail->parent('index');
	$trail->push('Инфрастуктура', route('index.infrastructure.index'));
});

Breadcrumbs::for('pages.about_developer', function (BreadcrumbTrail $trail) {
	$trail->parent('index');
	$trail->push('О застройщике', route('index.about.developer.index'));
});

Breadcrumbs::for('construction_progress.index', function (BreadcrumbTrail $trail) {
	$trail->parent('index');
	$trail->push('Ход строительства', route('index.construction.progress.index'));
});

Breadcrumbs::for('purchase-terms.index', function (BreadcrumbTrail $trail) {
	$trail->parent('index');
	$trail->push('Условия покупки', route('index.purchase.terms.index'));
});

Breadcrumbs::for('purchase-terms.show', function (BreadcrumbTrail $trail, $article) {
	$trail->parent('purchase-terms.index');
	$trail->push($article->title, $article->href);
});

Breadcrumbs::for('gen-plan.index', function (BreadcrumbTrail $trail) {
	$trail->parent('index');
	$trail->push('Генплан', route('index.map.index'));
});

Breadcrumbs::for('apartments.rooms', function (BreadcrumbTrail $trail, $rooms) {
    $trail->parent('realty.search');
    
    $rooms = (int)$rooms;
    $roomTitles = [
        1 => '1-комнатные квартиры',
        2 => '2-комнатные квартиры',
        3 => '3-комнатные квартиры',
        4 => '4-комнатные квартиры', 
        5 => '5-комнатные квартиры',
        6 => '6-комнатные квартиры'
    ];
    
    $title = $roomTitles[$rooms] ?? "{$rooms}-комнатные квартиры";
    
    // Используем полное имя роута с префиксом index.
    $trail->push($title, route('index.apartments.rooms', ['rooms' => $rooms]));
});


Breadcrumbs::for('investments', function (BreadcrumbTrail $trail) {
    $trail->parent('index');
    $trail->push('Инвестиции', '/investments');
});

Breadcrumbs::for('harbor-excursion', function (BreadcrumbTrail $trail) {
    $trail->parent('index');
    $trail->push('Экскурсия', route('index.harbor.excursion.index'));
});

Breadcrumbs::for('credit-calculator', function (BreadcrumbTrail $trail) {
    $trail->parent('index');
    $trail->push('Кредитный калькулятор', route('credit-calculator'));
});

Breadcrumbs::for('favorites', function (BreadcrumbTrail $trail) {
    $trail->parent('index');
    $trail->push('Избранное', route('favorites.index'));
});

Breadcrumbs::for('compare', function (BreadcrumbTrail $trail) {
    $trail->parent('index');
    $trail->push('Сравнить квартиры', route('compare.index'));
});


//Breadcrumbs::for('news', function (BreadcrumbTrail $trail) {
//    $trail->parent('index');
//    $trail->push('Новости', route('news.index'));
//});
//
//Breadcrumbs::for('news.show', function (BreadcrumbTrail $trail, $article) {
//    $trail->parent('news');
//    $trail->push($article->title, $article->href);
//});
//
//Breadcrumbs::for('catalog', function (BreadcrumbTrail $trail, $category) {
//	$trail->parent('index');
//
//	$ancestors = App\Models\Category::ancestorsAndSelf($category->id)->toFlatTree();
//	foreach ($ancestors as $key => $it) {
//		if(!$it->parent_id) continue;
//		$trail->push($it->title, $it->href);
//	}
//});
//
//Breadcrumbs::for('products.show', function (BreadcrumbTrail $trail, $product) {
//    $trail->parent('catalog', $product->category);
//    $trail->push($product->title, $product->href);
//});



