<?php

//use Spatie\Honeypot\ProtectAgainstSpam;

Cookie::queue('cookie', 'Y', 60);

require __DIR__.'/consent-withdrawal.php';

Route::get('/promo/{slug}', [App\Http\Controllers\Index\PromoPageController::class, 'show'])->name('promo');

Route::get('/usloviya-pokupki/installment', function () {
    return redirect('usloviya-pokupki', 301);
});
//Auth::loginUsingId(7, true);

//Route::get('/dev/test',[App\Http\Controllers\DevController::class, 'test']);

Route::get('/generate_pdf', [App\Http\Controllers\Index\GeneratePdfController::class, 'generate'])->middleware(\App\Http\Middleware\NoIndexPdf::class)->name('generate-pdf');

Route::get('/test_pdf', [App\Http\Controllers\Index\GeneratePdfController::class, 'test'])->middleware(\App\Http\Middleware\NoIndexPdf::class)->name('test-pdf');

Route::get('/investments', function () {
    $seoService = resolve(\App\Services\SeoService::class);

    return view('index2024.pages.investments', [
        'seo_view' => $seoService
            ->setOnlyUrl(true)
            ->seoView([]),
    ]);
});

Route::get('/consultation', function () {
          return view('index2024.static_form.consultation');
        });

Route::get('/pre-sale', function () {
          return view('index2024.static_form.pre-sale');
        });


Route::get('credit-calculator', [App\Http\Controllers\Index\CreditCalculatorController::class, 'index'])->name('credit-calculator');

Route::get('/exportcrm/test',[App\Http\Controllers\ExportCRM\Controller::class, 'test']);
Route::get('/exportcrm/export.json',[App\Http\Controllers\ExportCRM\Controller::class, 'index']);
Route::post('/exportcrm/hook',[App\Http\Controllers\ExportCRM\Controller::class, 'hook']);
Route::get('/exportcrm/check-house/{api_id}',[App\Http\Controllers\ExportCRM\Controller::class, 'checkHouse']);

Route::name('index.')->middleware(['analytics.tracker'])->group(function ($route) {
    $route->group(['prefix' => 'pages', 'as' => 'pages.'], function($route) {
        //$route->get('ekskursiya-v-zelenuyu-gavan', function () {
        //    return view('index2024/ekskursiya-v-zelenuyu-gavan/index');
        //});
        $route->get('cottage-tour', [App\Http\Controllers\Index\PageController::class, 'cottageTour'])->name('cottage-tour');
        $route->get('{slug}', [App\Http\Controllers\Index\PageController::class, 'show'])->name('show');
    });

    $route->group(['prefix' => 'news', 'as' => 'news.'], function($route) {
        $route->any('/', [App\Http\Controllers\Index\NewsController::class, 'index'])->name('index');
//        $route->get('/more', [App\Http\Controllers\Index\NewsController::class, 'more'])->name('more');
        $route->get('/{slug}', [App\Http\Controllers\Index\NewsController::class, 'show'])->name('show');
    });

    $route->group(['prefix' => 'realty-type', 'as' => 'realty.type.'], function($route) {
        $route->get('/index', [App\Http\Controllers\Index\RealtyTypController::class, 'index'])->name('index');
        $route->get('/{slug}', [App\Http\Controllers\Index\RealtyTypController::class, 'show'])->name('show');
    });

//    $route->group(['prefix' => 'gen-plan', 'as' => 'gen-plan.'], function($route) {
//        $route->get('/list', [App\Http\Controllers\Index\GenPlanController::class, 'list'])->name('list');
//        $route->get('/facade/{slug}', [App\Http\Controllers\Index\GenPlanController::class, 'facade'])->name('facade');
//        $route->get('/object/{slug}', [App\Http\Controllers\Index\GenPlanController::class, 'object'])->name('object');
//        $route->get('/tile/{slug}', [App\Http\Controllers\Index\GenPlanController::class, 'tile'])->name('tile');
//    });

	$route->get('/map', [App\Http\Controllers\Index\MapController::class, 'index'])->name('map.index');

    $route->group(['prefix' => 'house-type', 'as' => 'house.type.'], function($route) {
		$route->post('/tooltip/{id}', [App\Http\Controllers\Index\HouseTypController::class, 'tooltip'])->name('tooltip');
		$route->get('/{slug}', [App\Http\Controllers\Index\HouseTypController::class, 'show'])->name('show');
		$route->get('/{type_slug}/{floor_slug}', [App\Http\Controllers\Index\FloorController::class, 'show'])->name('floor.show');
        $route->get('/{type_slug}/{floor_slug}/{apartment_slug}', [App\Http\Controllers\Index\ApartmentController::class, 'show'])->name('apartment.show');
        $route->get('test/{type_slug}/{floor_slug}/{apartment_slug}', [App\Http\Controllers\Index\ApartmentController::class, 'premium_show'])->name('apartment.premium_show');
    });

//	$route->group(['prefix' => 'features', 'as' => 'features.'], function($route) {
//        $route->get('/{slug}', 'FeatureController@show')->name('show');
//    });

	$route->group(['prefix' => 'stories', 'as' => 'stories.'], function($route) {
        $route->get('/', [App\Http\Controllers\Index\StoryController::class, 'index'])->name('index');
        $route->get('/more', [App\Http\Controllers\Index\StoryController::class, 'more'])->name('more');
        $route->get('/{slug}', [App\Http\Controllers\Index\StoryController::class, 'show'])->name('show');
    });
    $route->group(['prefix' => 'advantages', 'as' => 'advantages.'], function($route) {
        $route->get('/', [App\Http\Controllers\Index\AdvantagesController::class, 'index'])->name('index');
        $route->get('/{slug}', [App\Http\Controllers\Index\AdvantagesController::class, 'show'])->name('show');
    });

    $route->group(['prefix' => 'finishings', 'as' => 'finishings.'], function($route) {
        $route->get('/', [App\Http\Controllers\Index\FinishingsController::class, 'index'])->name('index');
        $route->get('/{slug}', [App\Http\Controllers\Index\FinishingsController::class, 'show'])->name('show');
    });

    $route->get('/', [App\Http\Controllers\Index\HomeController::class, 'index'])->name('home.index');
    $route->get('/about-developer', [App\Http\Controllers\Index\AboutDeveloperController::class, 'index'])->name('about.developer.index');
    $route->get('/about-complex', [App\Http\Controllers\Index\AboutComplexController::class, 'index'])->name('about.complex.index');
    $route->get('/contacts', [App\Http\Controllers\Index\ContactController::class, 'index'])->name('contacts.index');
    $route->get('/smart-house', [App\Http\Controllers\Index\SmartHouseController::class, 'index'])->name('smart.house.index');
    $route->get('/infrastructure', [App\Http\Controllers\Index\InfrastructureController::class, 'index'])->name('infrastructure.index');
    $route->get('/harbor-excursion', [App\Http\Controllers\Index\HarborExcursionController::class, 'index'])->name('harbor.excursion.index');


	$route->get('/forms/{slug}', [App\Http\Controllers\Index\FormsController::class, 'show'])->name('forms.show');
	$route->post('/forms/{slug}', [App\Http\Controllers\Index\FormsController::class, 'store'])->name('form');

    $route->get('/construction-progress', [App\Http\Controllers\Index\ConstructionProgressController::class, 'index'])->name('construction.progress.index');
    $route->get('/construction-progress/{date}', [App\Http\Controllers\Index\ConstructionProgressController::class, 'show'])->name('construction.progress.show');

    $route->get('/gallery', [App\Http\Controllers\Index\PhotoGalleriesController::class, 'index'])->name('photo_gallery.index');
    $route->get('/gallery/{date}', [App\Http\Controllers\Index\PhotoGalleriesController::class, 'show'])->name('photo_gallery.show');

/*     $route->get('/kek', [App\Http\Controllers\Index\PurchaseTermController::class, 'index'])->name('purchase.terms.index'); */
    $route->get('/usloviya-pokupki', [App\Http\Controllers\Index\BuyingOptionsController::class, 'index'])->name('purchase.terms.index');
    $route->get('/usloviya-pokupki/{slug}', [App\Http\Controllers\Index\PurchaseTermController::class, 'show'])->name('purchase.terms.show');

    $route->get('/immovables', [App\Http\Controllers\Index\ImmovableController::class, 'index'])->name('immovables.index');

    $route->get('/immovables/{rooms}-komnatnye', [App\Http\Controllers\Index\RealtySearchController::class, 'byRooms'])
     ->where('rooms', '[0-6]')
     ->name('apartments.rooms');


//    $route->get('/test', 'Test@index')->name('test.index');

    $route->get('/realty-search', [App\Http\Controllers\Index\RealtySearchController::class, 'index'])->name('realty.search.index');
    Route::get('/realty-search/filter-options', [App\Http\Controllers\Index\RealtySearchController::class, 'getDynamicFiltersData']);
    $route->get('/credits', [App\Http\Controllers\Index\CreditsController::class, 'index'])->name('credits.index');
    $route->post('/credits', [App\Http\Controllers\Index\CreditsController::class, 'calculation']);
    $route->post('/credits/info', [App\Http\Controllers\Index\CreditsController::class, 'info']);
    $route->post('/credits/download', [App\Http\Controllers\Index\CreditsController::class, 'download']);

	$route->group(['prefix' => 'parking-lots', 'as' => 'parkings.'], function($route) {
        $route->get('/', [App\Http\Controllers\Index\ParkingController::class, 'index'])->name('index');
        $route->get('/{slug}', [App\Http\Controllers\Index\ParkingController::class, 'show'])->name('show');
        $route->get('/{type_slug}/{level_slug}', [App\Http\Controllers\Index\ParkingLevelController::class, 'show'])->name('level.show');
    });

    $route->get('/apartment-types/{slug}', [App\Http\Controllers\Index\ApartmentTypeController::class, 'show'])->name('apartment-types.show');

//	$route->group(['prefix' => 'house-type', 'as' => 'house.type.'], function($route) {
//		$route->post('/tooltip/{id}', 'HouseTypController@tooltip')->name('tooltip');
//		$route->get('/{slug}', 'HouseTypController@show')->name('show');
//		$route->get('/{type_slug}/{floor_slug}', 'FloorController@show')->name('floor.show');
//        $route->get('/{type_slug}/{floor_slug}/{apartment_slug}', 'ApartmentController@show')->name('apartment.show');
//    });

	$route->post('/popups/{slug}',[App\Http\Controllers\Index\PopupsController::class, 'show'])->name('popup');
});



//Route::view('/test-banner', 'index.test.banner');
Route::get('/setting-cookie', [App\Http\Controllers\Index\SettingCookiesController::class, 'create']);
Route::post('/setting-cookie', [App\Http\Controllers\Index\SettingCookiesController::class, 'settingCookies'])->name('setting.cookie');

Route::get('favorites', [App\Http\Controllers\Index\FavoriteController::class, 'index'])->name('favorites.index');
Route::post('/favorites/{apartment}/toggle', [App\Http\Controllers\Index\FavoriteController::class, 'toggle'])
    ->name('favorites.toggle');

Route::get('compare', [App\Http\Controllers\Index\CompareController::class, 'index', 'index'])->name('compare.index');
Route::post('/compare/{apartment}/toggle', [App\Http\Controllers\Index\CompareController::class, 'toggle'])
    ->name('compare.toggle');

Route::get('/_dev/sync', [App\Http\Controllers\DevController::class, 'sync']);
//Route::get('/_dev/test', function () {
//Route::get('/_dev/test', function () {
////	phpinfo();
//    dump(\DB::table('users')->get());
//    dd(\DB::connection('old_site')->table('users')->get());
//});
Route::get('/_dev/{slug}', function ($slug) {
    return view('index._dev.'.$slug);
});

Route::prefix('api')->group(function () {
    Route::get('events', [App\Http\Controllers\API\EventsController::class, 'index']);
    Route::prefix('parking')->group(function () {
        Route::get('/{slug}', [App\Http\Controllers\API\ParkingController::class, 'show']);
        Route::post('/{slug}/filter', [App\Http\Controllers\API\ParkingController::class, 'filter']);
        Route::get('/{slug}/floor/{floor}', [App\Http\Controllers\API\ParkingController::class, 'floor']);
    });
});

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

require __DIR__.'/admin.php';
