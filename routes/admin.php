<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//use  App\Http\Middleware\Admin;

Route::namespace('\App\Http\Controllers\Admin')->prefix('admin')->name('admin.')->group(function ($route) {
	Route::get('login', 'Auth\LoginController@showLoginForm');
	Route::post('login', 'Auth\LoginController@login')->name('login');
	Route::any('logout', 'Auth\LoginController@logout')->name('logout');

	Route::middleware(\App\Http\Middleware\Admin::class)->group(function ($route) {
		Route::get('/', 'HomeController@index')->name('home.index');
		Route::get('new-counts', 'HomeController@newCounts')->name('home.new-counts');

		Route::prefix('window-orientation-lab')
			->as('window-orientation-lab.')
			->middleware(\App\Http\Middleware\EnsureWindowOrientationLabEnabled::class)
			->group(function () {
				Route::get('houses/{house}', 'WindowOrientationLabController@dashboard')->name('dashboard');
				Route::post('houses/{house}/compasses', 'WindowOrientationLabController@storeCompasses')->name('compasses.store');
				Route::post('houses/{house}/layout', 'WindowOrientationLabController@storeHouseLayout')->name('layout.store');
				Route::post('houses/{house}/visibility', 'WindowOrientationLabController@storeVisibility')->name('visibility.store');
				Route::get('houses/{house}/floors/{floor}', 'WindowOrientationLabController@editor')->name('floors.editor');
				Route::get('houses/{house}/floors/{floor}/geometry', 'WindowOrientationLabController@geometry')->name('floors.geometry');
				Route::post('houses/{house}/floors/{floor}/marks', 'WindowOrientationLabController@storeMarks')->name('floors.marks.store');
				Route::post('houses/{house}/floors/{floor}/calculate', 'WindowOrientationLabController@calculate')->name('floors.calculate');
				Route::delete('houses/{house}/floors/{floor}', 'WindowOrientationLabController@resetFloor')->name('floors.reset');
			});

		// W-13: windows read from the floor plans (the house's «Окна» tab and the floor review screen)
		Route::prefix('windows')->as('windows.')->group(function () {
			// Windows 2.0 preview is read-only and disabled unless explicitly enabled.
			Route::get('houses/{house}/preview-v2', 'WindowsV2PreviewController@show')->name('v2.preview');
			Route::post('houses/{house}/preview-v2/visibility', 'WindowsV2PreviewController@storeVisibility')->name('v2.visibility.store');
			Route::post('houses/{house}/settings', 'WindowsController@storeSettings')->name('settings.store');
			Route::post('houses/{house}/compute', 'WindowsController@compute')->name('compute');
			Route::get('floors/{floor}', 'WindowsController@floor')->name('floor');
			Route::get('floors/{floor}/data', 'WindowsController@floorData')->name('floor.data');
			Route::post('floors/{floor}/compute', 'WindowsController@computeFloor')->name('floor.compute');
			Route::post('floors/{floor}/windows', 'WindowsController@add')->name('windows.add');
			Route::post('floors/{floor}/windows/{window}/flip', 'WindowsController@flip')->name('windows.flip');
			Route::delete('floors/{floor}/windows/{window}', 'WindowsController@remove')->name('windows.remove');
			Route::post('floors/{floor}/reviewed', 'WindowsController@reviewed')->name('reviewed');
		});

		Route::group(['prefix' => 'page-component', 'as' => 'page-components.'], function () {
			Route::get('{slug}/edit', 'PageComponentController@edit')->name('edit');
			Route::post('{slug}/store', 'PageComponentController@store')->name('store');
			Route::post('{slug}/order-menu-items', 'PageComponentController@orderMenuItems')->name('order-menu-items');
			Route::get('{slug}/order-menu-items-page', 'PageComponentController@orderMenuItemsPage')->name('order-menu-items-page');
		});

		Route::group(['prefix' => 'upload', 'as' => 'upload.'], function () {
			Route::post('images', 'UploadController@images')->name('images');
			Route::post('froala-images', 'UploadController@froalaImages')->name('froala-images');
			Route::post('files', 'UploadController@files')->name('files');
			Route::post('froala-files', 'UploadController@froalaFiles')->name('froala-files');
			Route::get('delete-video/{video}', 'UploadController@deleteVideo')->name('delete-video');
		});

		Route::group(['prefix' => 'sliders', 'as' => 'sliders.', 'namespace' => 'Sliders'], function () {
			Route::get('home-sliders/edit', 'HomeSliderController@edit')->name('home-sliders.edit');
			Route::post('home-sliders/store', 'HomeSliderController@store')->name('home-sliders.store');
			Route::get('home-sliders/order', 'HomeSliderController@order')->name('home-sliders.order-page');
			Route::post('home-sliders/reorder', 'HomeSliderController@reorder')->name('home-sliders.order');
			Route::post('about-developer/store', 'AboutDeveloperSliderController@store')->name('about-developer-sliders.store');
			Route::post('harbor-excursion/store', 'HarborExcursionSliderController@store')->name('harbor-excursion-sliders.store');
			Route::post('harbor-excursion-gallery/store', 'HarborExcursionGallerySliderController@store')->name('harbor-excursion-gallery-sliders.store');
			Route::post('harbor-excursion-gallery-offer/store', 'HarborExcursionGalleryOfferController@store')->name('harbor-excursion-gallery-offer-sliders.store');
			Route::post('harbor-excursion-icon/store', 'HarborExcursionIconSliderController@store')->name('harbor-excursion-icon-sliders.store');
			Route::post('harbor-excursion-single-photo/store', 'HarborExcursionSinglePhotoSliderController@store')->name('harbor-excursion-single-photo-sliders.store');
		});

		Route::group(['prefix' => 'static-pages', 'as' => 'static.pages.', 'namespace' => 'StaticPages'], function () {
			Route::get('about-developer', 'StaticPageController@aboutDeveloper')->name('about-developer');
			Route::get('about-complex', 'StaticPageController@aboutComplex')->name('about-complex');
			Route::get('home', 'StaticPageController@home')->name('home');
			Route::get('immovables', 'StaticPageController@immovables')->name('immovables');
			Route::get('contacts', 'StaticPageController@contacts')->name('contacts');
			Route::get('smart-house', 'StaticPageController@smartHouse')->name('smart-house');
			Route::get('infrastructure', 'StaticPageController@infrastructure')->name('infrastructure');
			Route::get('map', 'StaticPageController@map')->name('map');
			Route::get('finishings', 'StaticPageController@finishings')->name('finishings');
			Route::get('harbor-excursion', 'StaticPageController@harborExcursion')->name('harbor-excursion');
			Route::get('privacy', 'StaticPageController@privacyPolicy')->name('privacy');
	//        Route::get('test', 'StaticPageController@test')->name('test');
		});

		Route::get('{id}/datails-order-page', 'BankOfferController@datailsOrderPage')->name('bank-offers.datails-order-page');
		Route::post('{id}/datails-order', 'BankOfferController@datailsOrder')->name('bank-offers.datails-order');

		Route::get('promo-pages/search-objects', 'PromoPageController@searchObjects')->name('promo-pages.search-objects');
		Route::adminGroup(\App\Models\PromoPage::class);
		Route::adminGroup(\App\Models\User\User::class);
		Route::adminGroup(\App\Models\Page::class);
		Route::adminGroup(\App\Models\Article::class);
		Route::adminGroup(\App\Models\Event::class);
		Route::adminGroup(\App\Models\Story::class);
		Route::adminGroup(\App\Models\Advantage::class);
		Route::adminGroup(\App\Models\UserRequest::class);
		Route::adminGroup(\App\Models\PhotoReport::class);
		Route::adminGroup(\App\Models\PhotoGallery::class);
		Route::adminGroup(\App\Models\RealtyType::class);
		Route::adminGroup(\App\Models\HousType::class);
		Route::adminGroup(\App\Models\PurchaseTerm::class);
		Route::adminGroup(\App\Models\BankOffer::class);
		Route::adminGroup(\App\Models\GenPlanScheme::class);
		Route::adminGroup(\App\Models\GenPlanObject::class);
		Route::adminGroup(\App\Models\GenPlanCategory::class);
		Route::adminGroup(\App\Models\Infrastructure::class);
		Route::adminGroup(\App\Models\Bank::class);
		Route::adminGroup(\App\Models\Credit::class);
		Route::adminGroup(\App\Models\SeoTag::class);
		Route::adminGroup(\App\Models\Feature::class);
	    Route::adminGroup(\App\Models\ApartmentType::class);
	    Route::adminGroup(\App\Models\PremiumAdvantages::class);
//		Route::adminGroup(\App\Models\ApartmentTypePage::class);
		Route::adminGroup(\App\Models\ApartmentDecoration::class);
		Route::adminGroup(\App\Models\Quarter::class, ['prefix' => 'map/quarters', 'as' => 'map.quarters.']);
		Route::adminGroup(\App\Models\Tag::class);
		Route::adminGroup(\App\Models\InfrastructureCategory::class);
		Route::adminGroup(\App\Models\InfrastructureItem::class);
		Route::adminGroup(\App\Models\Redirect::class);
		Route::adminGroup(\App\Models\Finishing::class);
		Route::adminGroup(\App\Models\ApartmentExtra::class);
		Route::adminGroup(\App\Models\WindowView::class);


		Route::group(['prefix' => 'hous-types'], function () {
			Route::get('/{hous_type_id}/floor/add', 'FloorController@form')->name('floors.add');
			Route::post('/{hous_type_id}/floor/store/{floor_id?}', 'FloorController@store')->name('floors.store');
			Route::get('/{hous_type_id}/floor/{floor_id}/edit', 'FloorController@form')->name('floors.edit');
			Route::get('/{hous_type_id}/floor/{floor_id}/delete', 'FloorController@delete')->name('floors.delete');
			Route::get('/{hous_type_id}/sync-apartments',[App\Http\Controllers\ExportCRM\Controller::class, 'syncApartments'])->name('housetype.crmsync');
			Route::post('/{hous_type_id}/sync-data',[App\Http\Controllers\ExportCRM\Controller::class, 'syncAddressManually'])->name('housetype.crmsync.data');
			Route::get('/{hous_type_id}/send-apartments-href-to-crm',[App\Http\Controllers\ExportCRM\Controller::class, 'sendApartmentHrefsToCRM2024'])->name('housetype.crmsend.apartments.href');
		});

		Route::group(['prefix' => 'floor'], function () {
			Route::get('/{floor_id}/apartment/add', 'ApartmentController@form')->name('apartments.add');
			Route::post('/{floor_id}/apartment/store/{apartment_id?}', 'ApartmentController@store')->name('apartments.store');
			Route::get('/{floor_id}/apartment/{apartment_id}/edit', 'ApartmentController@form')->name('apartments.edit');
			Route::get('/{floor_id}/apartment/{apartment_id}/delete', 'ApartmentController@delete')->name('apartments.delete');
			Route::post('/{floor_id}/apartment/{apartment_id}/fast', 'ApartmentController@fast')->name('apartments.fast');
		});

		Route::adminGroup(\App\Models\Parking::class);

		Route::group(['prefix' => 'parkings'], function () {
			Route::get('/{parking_id}/level/add', 'ParkingLevelController@form')->name('parking-levels.add');
			Route::post('/{parking_id}/level/store/{floor_id?}', 'ParkingLevelController@store')->name('parking-levels.store');
			Route::get('/{parking_id}/level/{level_id}/edit', 'ParkingLevelController@form')->name('parking-levels.edit');
			Route::get('/{parking_id}/level/{level_id}/delete', 'ParkingLevelController@delete')->name('parking-levels.delete');
			Route::get('/{parking_id}/sync-carplaces-data',[App\Http\Controllers\ExportCRM\Controller::class, 'syncParkingCarplacesData'])->name('carplaces.crmsyncdata');
		});

		Route::group(['prefix' => 'parking-levels'], function () {
			Route::get('/{parking_level_id}/carplace/add', 'CarplaceController@form')->name('carplaces.add');
			Route::post('/{parking_level_id}/carplace/store/{carplace_id?}', 'CarplaceController@store')->name('carplaces.store');
			Route::get('/{parking_level_id}/carplace/{carplace_id}/edit', 'CarplaceController@form')->name('carplaces.edit');
			Route::get('/{parking_level_id}/carplace/{carplace_id}/delete', 'CarplaceController@delete')->name('carplaces.delete');
			Route::post('/{parking_level_id}/carplace/{carplace_id}/fast', 'CarplaceController@fast')->name('carplaces.fast');
		});

		Route::group(['prefix' => 'map'], function () {
			Route::get('/objects', 'MapController@indexObjects')->name('map.objects');
			Route::post('/objects', 'MapController@storeObjects');
//			Route::get('/quarters', 'MapController@indexQuarters')->name('map.quarters');
//			Route::post('/quarters', 'MapController@storeQuarters');
		});

		Route::get('realty-types/{id}/add-scenario', [App\Http\Controllers\Admin\RealtyTypeController::class, 'addScenario'])
        ->name('realty-types.add-scenario');
        Route::get('realty-types/{id}/delete-scenario/{scenarioId}', [App\Http\Controllers\Admin\RealtyTypeController::class, 'deleteScenario'])
            ->name('realty-types.delete-scenario');
    	});
});
