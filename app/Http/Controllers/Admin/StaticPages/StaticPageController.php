<?php

namespace App\Http\Controllers\Admin\StaticPages;

use App\Http\Controllers\Controller;
use App\Models\Sliders\AboutDeveloperSlider;
use App\Models\Sliders\HarborExcursionSlider;
use App\Models\Sliders\HarborExcursionGallerySlider;
use App\Models\Sliders\HarborExcursionGalleryOffer;
use App\Models\Sliders\HarborExcursionIconSlider;
use App\Models\Sliders\HarborExcursionSinglePhotoSlider;
use App\Models\Sliders\HomeSlider;
use App\Models\InfrastructureItem;
use App\Services\PageComponents;

class StaticPageController extends Controller
{
    public function immovables(PageComponents $pageComponents)
    {
        $immovablesText = $pageComponents->getComponents(PageComponents::SLUG_IMMOVABLES_TEXT);
        $immovablesApartmentTypes = $pageComponents->getComponents(PageComponents::SLUG_IMMOVABLES_APARTMENT_TYPES);

        return view("admin.static-pages.immovables.form", compact('immovablesText', 'immovablesApartmentTypes'));
    }

    public function privacyPolicy(PageComponents $pageComponents)
    {
        $privacyPolicy = $pageComponents->getComponents(PageComponents::PRIVACY_POLICY_TEXT);

        return view("admin.static-pages.privacy-policy.form", compact('privacyPolicy'));
    }

    public function contacts(PageComponents $pageComponents)
    {
        $contactsText = $pageComponents->getComponents(PageComponents::SLUG_CONTACTS_TEXT);

        return view("admin.static-pages.contacts.form", compact('contactsText'));
    }

    public function aboutDeveloper(PageComponents $pageComponents)
    {
        $sliders = AboutDeveloperSlider::all();

        $component = $pageComponents->getComponents(PageComponents::SLUG_ABOUT_DEVELOPER);

        if (! $component) {
            abort(404);
        }

        return view("admin.static-pages.about-developer.form", compact('sliders', 'component'));
    }

    public function aboutComplex(PageComponents $pageComponents)
    {
        $componentBenefits = $pageComponents->getComponents(PageComponents::SLUG_ABOUT_COMPLEX_BENEFITS);
        $componentQuotes = $pageComponents->getComponents(PageComponents::SLUG_ABOUT_COMPLEX_QUOTES);
        $componentMain = $pageComponents->getComponents(PageComponents::SLUG_ABOUT_COMPLEX);
        $componentGenplan = $pageComponents->getComponents(PageComponents::SLUG_ABOUT_COMPLEX_GENPLAN);
//dd($componentGenplan->images());
        if (!$componentBenefits || !$componentQuotes || !$componentMain || !$componentGenplan) {
            abort(404);
        }

        return view("admin.static-pages.about-complex.form", compact('componentBenefits', 'componentQuotes', 'componentMain','componentGenplan'));
    }

    public function home(PageComponents $pageComponents)
    {
//        $sliders = HomeSlider::all();

//        $aboutComplex = $pageComponents->getComponents(PageComponents::SLUG_HOME_ABOUT_COMPLEX);
        $aboutDeveloper = $pageComponents->getComponents(PageComponents::SLUG_HOME_ABOUT_DEVELOPER);

//        if (!$aboutComplex || !$aboutDeveloper) {
//            abort(404);
//        }

        $firstScreen = $pageComponents->getComponents(PageComponents::SLUG_HOME_FIRST_SCREEN);
        $territory = $pageComponents->getComponents(PageComponents::SLUG_HOME_TERRITORY);
        $variants = $pageComponents->getComponents(PageComponents::SLUG_HOME_VARIANTS);
        $service = $pageComponents->getComponents(PageComponents::SLUG_HOME_SERVICE);

        return view("admin.static-pages.home.form", compact('aboutDeveloper','firstScreen', 'territory', 'variants', 'service'));
    }

    public function smartHouse(PageComponents $pageComponents)
    {
        $smartHouseText = $pageComponents->getComponents(PageComponents::SLUG_SMART_HOUSE_TEXT);

        return view("admin.static-pages.smart-house.form", compact('smartHouseText'));
    }

	public function infrastructure(PageComponents $pageComponents)
    {
        $component = $pageComponents->getComponents(PageComponents::SLUG_INFRASTRUCTURE);

        if (! $component) {
            abort(404);
        }

		$infrastructureItems = InfrastructureItem::all();
        return view("admin.static-pages.infrastructure.form", compact('component', 'infrastructureItems'));
    }

    public function map(PageComponents $pageComponents)
    {
        $component = $pageComponents->getComponents(PageComponents::SLUG_MAP);

        if (! $component) {
            abort(404);
        }

        return view("admin.static-pages.map.form", compact('component'));
    }

	public function finishings(PageComponents $pageComponents)
	{
		$finishingsText = $pageComponents->getComponents(PageComponents::SLUG_FINISHINGS_TEXT);
		$finishingsApartmentTypes = $pageComponents->getComponents(PageComponents::SLUG_FINISHINGS_APARTMENT_TYPES);

		return view("admin.static-pages.finishings.form", compact('finishingsText', 'finishingsApartmentTypes'));
	}

    public function harborExcursion(PageComponents $pageComponents)
{
    $sliders = HarborExcursionSlider::all();
    $gallerySliders = HarborExcursionGallerySlider::all();
    $galleryOfferSliders = HarborExcursionGalleryOffer::all();
    $iconSliders = HarborExcursionIconSlider::all();
    $singlePhotoSliders = HarborExcursionSinglePhotoSlider::all();

    $harborExcursionText = $pageComponents->getComponents(PageComponents::SLUG_HARBOR_EXCURSION_TEXT);

    return view("admin.static-pages.harbor-excursion.form", compact(
        'sliders',
        'gallerySliders',
        'galleryOfferSliders',
        'iconSliders',
        'harborExcursionText',
        'singlePhotoSliders'
    ));
}
}
