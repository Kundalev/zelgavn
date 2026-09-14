<?php

namespace App\Services;

use App\FieldTypes\JsonType;
use App\FieldTypes\MenuItemType;
use App\FieldTypes\TextType;
use App\Models\CustomAttributes\CustomAttributesScheme;
use App\Models\Page;

class PageComponents
{
    const SLUG_HEAD_MENU = "head-menu";
    const SLUG_ABOUT_DEVELOPER = "about-developer";
    const SLUG_ABOUT_COMPLEX_BENEFITS = "about_complex_benefits";
    const SLUG_ABOUT_COMPLEX = "about_complex_main";
    const SLUG_ABOUT_COMPLEX_QUOTES = "about_complex_quotes";
    const SLUG_ABOUT_COMPLEX_GENPLAN = "about_complex_genplan";
    const SLUG_SETTINGS = "settings";
    const SLUG_RATES = "rates";
    const SLUG_LEFT_MENU = "left-menu";
    const SLUG_HOME_ABOUT_COMPLEX = "home-about-complex";
    const SLUG_HOME_ABOUT_DEVELOPER = "home-about-developer";

    const SLUG_HOME_FIRST_SCREEN = "home-first-screen";
    const SLUG_HOME_TERRITORY = "home-territory";
    const SLUG_HOME_VARIANTS = "home-variants";
    const SLUG_HOME_SERVICE = "home-service";

    const SLUG_PURCHASE_TERMS_TEXT = "purchase-terms-text";
    const SLUG_IMMOVABLES_TEXT = "immovables_text";
    const SLUG_IMMOVABLES_APARTMENT_TYPES = "immovables_apartment_types";
    const SLUG_CONTACTS_TEXT = "contacts_text";
    const SLUG_SMART_HOUSE_TEXT = "smart_house_text";
    const SLUG_DROP_MENU_1 = "drop-menu-1";
    const SLUG_DROP_MENU_2 = "drop-menu-2";
    const SLUG_NAVIGATION_MENU = "navigation-menu";
	const SLUG_FOOTER_INFRASTRUCTURE = 'footer-infrastructure';
	const SLUG_FOOTER_DECORATION = 'footer-decoration';
	const SLUG_FOOTER_CLIENTS = 'footer-clients';
    const SLUG_INFRASTRUCTURE = "infrastructure";
    const SLUG_FINISHINGS_TEXT = "finishings_text";
    const SLUG_FINISHINGS_APARTMENT_TYPES = "finishings_apartment_types";

    const SLUG_MAP = "map";

    const SLUG_HARBOR_EXCURSION_TEXT = 'harbor-excursion-text';

    const PRIVACY_POLICY_TEXT = "privacy_policy";


    const COMPONENT_SLUGS = [
        self::SLUG_HEAD_MENU,
        self::SLUG_IMMOVABLES_TEXT,
        self::SLUG_IMMOVABLES_APARTMENT_TYPES,
        self::SLUG_HEAD_MENU,
        self::SLUG_ABOUT_DEVELOPER,
        self::SLUG_ABOUT_COMPLEX_BENEFITS,
        self::SLUG_ABOUT_COMPLEX,
        self::SLUG_ABOUT_COMPLEX_QUOTES,
        self::SLUG_ABOUT_COMPLEX_GENPLAN,
        self::SLUG_SETTINGS,
        self::SLUG_LEFT_MENU,
        self::SLUG_HOME_ABOUT_COMPLEX,
        self::SLUG_HOME_ABOUT_DEVELOPER,
        self::SLUG_HOME_FIRST_SCREEN,
        self::SLUG_HOME_TERRITORY,
        self::SLUG_HOME_VARIANTS,
        self::SLUG_HOME_SERVICE,
        self::SLUG_PURCHASE_TERMS_TEXT,
        self::SLUG_DROP_MENU_1,
        self::SLUG_DROP_MENU_2,
        self::SLUG_NAVIGATION_MENU,
        self::SLUG_FOOTER_INFRASTRUCTURE,
        self::SLUG_FOOTER_DECORATION,
        self::SLUG_FOOTER_CLIENTS,
        self::SLUG_RATES,
        self::SLUG_INFRASTRUCTURE,
        self::SLUG_MAP,
        self::SLUG_FINISHINGS_TEXT,
        self::SLUG_FINISHINGS_APARTMENT_TYPES,
        self::SLUG_HARBOR_EXCURSION_TEXT,
        self::PRIVACY_POLICY_TEXT,
    ];

    protected $dataLoad;

    protected function immovablesText()
    {
        $page = $this->getPage(self::SLUG_IMMOVABLES_TEXT);

        $scheme = new CustomAttributesScheme();

        $scheme
        	->add('title', new TextType())
			->add('content_title', new TextType())
            ->add('content', new TextType());

        $page->setCustomAttributesScheme($scheme);

        return $page;
    }

    protected function immovablesApartmentTypes()
    {
        $page = $this->getPage(self::SLUG_IMMOVABLES_APARTMENT_TYPES);

        $scheme = new CustomAttributesScheme();

        $scheme
			->add('title', new TextType())
			->add('content', new TextType());

        $page->setCustomAttributesScheme($scheme);

        return $page;
    }

    protected function contactsText()
    {
        $page = $this->getPage(self::SLUG_CONTACTS_TEXT);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('title', new TextType())
            ->add('content', new TextType());

        $page->setCustomAttributesScheme($scheme);

        return $page;
    }

    protected function privacyPolicyText()
    {
        $page = $this->getPage(self::PRIVACY_POLICY_TEXT);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('title', new TextType())
            ->add('content', new TextType());

        $page->setCustomAttributesScheme($scheme);

        return $page;
    }

    protected function smartHouseText()
    {
        $page = $this->getPage(self::SLUG_SMART_HOUSE_TEXT);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('title', new TextType())
            ->add('content', new TextType())
            ->add('google_play', new TextType())
            ->add('app_store', new TextType());

        $page->setCustomAttributesScheme($scheme);

        return $page;
    }

    protected function purchaseTermsText()
    {
        $page = $this->getPage(self::SLUG_PURCHASE_TERMS_TEXT);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('title', new TextType())
            ->add('content', new TextType());

        $page->setCustomAttributesScheme($scheme);

        return $page;
    }

    protected function aboutComplex()
    {
        $page = $this->getPage(self::SLUG_ABOUT_COMPLEX);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('title', new TextType())
            ->add('subtitle', new TextType())
            ->add('content', new TextType())
            ->add('short_content', new TextType())
            ->add('info_title', new TextType())
            ->add('title_tur_3d', new TextType())
            ->add('iframe_3d', new TextType())
            ->add('link_video', new TextType());

        $page->setCustomAttributesScheme($scheme);

        $page->setImagesConfig([
            'main' => [
                'genplan' => [
                    'width' => 1170,
                    'quality' => 90,
                ],
                'fullhd' => [
                    'width' => 1901,
                    'quality' => 90,
                ],
            ],
        ]);

        return $page;
    }

    protected function aboutComplexQuotes()
    {
        $page = $this->getPage(self::SLUG_ABOUT_COMPLEX_QUOTES);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('name', new TextType())
            ->add('position', new TextType())
            ->add('content', new TextType());

        $page->setCustomAttributesScheme($scheme);

        $page->setImagesConfig([
            'main' => [
                'main' => [
                    'width' => 600,
                    'quality' => 90,
                ]
            ],
        ]);

        return $page;
    }

    protected function aboutComplexGenplan()
    {
        $page = $this->getPage(self::SLUG_ABOUT_COMPLEX_GENPLAN);

        $scheme = new CustomAttributesScheme();

        $page->setCustomAttributesScheme($scheme);

        $page->setImagesConfig([
            'main' => [
                'genplan' => [
                    'width' => 1170,
                    'quality' => 90,
                ],
				'fullhd' => [
                    'width' => 1901,
                    'quality' => 90,
                ],
            ],
        ]);

        return $page;
    }


    protected function aboutComplexBenefits()
    {
        $page = $this->getPage(self::SLUG_ABOUT_COMPLEX_BENEFITS);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('title', new TextType())
            ->add('subtitle', new TextType())
            ->add('content', new TextType())
            ->add('short_content', new TextType())
            ->add('info_title', new TextType());

        $page->setCustomAttributesScheme($scheme);

        $page->setImagesConfig([
            'main' => [
                'index' => [
                    'width' => 870,
                    'height' => 420,
                    'quality' => 90,
                ],
            ],
        ]);

        return $page;
    }

    protected function aboutDeveloper()
    {
        $page = $this->getPage(self::SLUG_ABOUT_DEVELOPER);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('title', new TextType())
//            ->add('subtitle', new TextType())
            ->add('info_title', new TextType())
            ->add('info_content', new TextType())
            ->add('content_title', new TextType())
            ->add('content', new TextType());
//            ->add('short_content', new TextType())


        $page->setCustomAttributesScheme($scheme);

        return $page;
    }

	protected function rates()
    {
        $page = $this->getPage(self::SLUG_RATES);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('byn_usd', new TextType())
            ->add('usd_rub', new TextType());

        $page->setCustomAttributesScheme($scheme);

        return $page;
    }

    protected function settings()
    {
        $page = $this->getPage(self::SLUG_SETTINGS);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('phone', new TextType())
            ->add('building_types', new TextType())
            ->add('immovables_building_types', new TextType())
            ->add('address', new TextType())
            ->add('work_time', new TextType())
            ->add('phone_clear', new TextType())
            ->add('email', new TextType())
            ->add('sales_office', new TextType())
            ->add('sales_phone', new TextType())
            ->add('callback_popup_text', new TextType())
            ->add('emails', new JsonType())
            ->add('tg', new TextType())
            ->add('viber', new TextType())
            ->add('youtube', new TextType())
            ->add('inst', new TextType());

        $page->setCustomAttributesScheme($scheme);

        return $page;
    }

    protected function headMenu()
    {
        $page = $this->getPage(self::SLUG_HEAD_MENU);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('menu_items', new MenuItemType());

        $page->setCustomAttributesScheme($scheme);
        return $page;
    }

    protected function leftMenu()
    {
        $page = $this->getPage(self::SLUG_LEFT_MENU);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('menu_items', new MenuItemType());

        $page->setCustomAttributesScheme($scheme);

        return $page;
    }
    protected function dropMenu1()
    {
        $page = $this->getPage(self::SLUG_DROP_MENU_1);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('menu_items', new MenuItemType());

        $page->setCustomAttributesScheme($scheme);

        return $page;
    }

    protected function dropMenu2()
    {
        $page = $this->getPage(self::SLUG_DROP_MENU_2);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('menu_items', new MenuItemType());

        $page->setCustomAttributesScheme($scheme);

        return $page;
    }

    protected function navigationMenu()
    {
        $page = $this->getPage(self::SLUG_NAVIGATION_MENU);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('menu_items', new MenuItemType());

        $page->setCustomAttributesScheme($scheme);

        return $page;
    }



    protected function footerMenuInfrastucture()
    {
        $page = $this->getPage(self::SLUG_FOOTER_INFRASTRUCTURE);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('menu_items', new MenuItemType());

        $page->setCustomAttributesScheme($scheme);

        return $page;
    }

    protected function footerMenuDecoration()
    {
        $page = $this->getPage(self::SLUG_FOOTER_DECORATION);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('menu_items', new MenuItemType());

        $page->setCustomAttributesScheme($scheme);

        return $page;
    }

    protected function footerMenuClients()
    {
        $page = $this->getPage(self::SLUG_FOOTER_CLIENTS);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('menu_items', new MenuItemType());

        $page->setCustomAttributesScheme($scheme);

        return $page;
    }


    protected function homeAboutComplex()
    {
        $page = $this->getPage(self::SLUG_HOME_ABOUT_COMPLEX);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('description', new TextType())
            ->add('title', new TextType());

        $page->setCustomAttributesScheme($scheme);

        return $page;
    }

    protected function homeAboutDeveloper()
    {
        $page = $this->getPage(self::SLUG_HOME_ABOUT_DEVELOPER);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('years', new TextType())
            ->add('description', new TextType())
            ->add('title', new TextType());

        $page->setCustomAttributesScheme($scheme);

//        $page->setImagesConfig([
//            'main' => [
//                'index' => [
//                    'width' => 870,
//                    'height' => 420,
//                    'quality' => 90,
//                ],
//            ],
//        ]);

        return $page;
    }

    protected function homeFirstScreen()
    {
        $page = $this->getPage(self::SLUG_HOME_FIRST_SCREEN);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('title', new TextType());

        $page->setCustomAttributesScheme($scheme);

        $page->setImagesConfig([
            'main' => [
                'index' => [
                    'width' => 1440,
                    'height' => 860,
                    'quality' => 100,
                ],
            ],
        ]);

        return $page;
    }

     protected function homeTerritory()
    {
        $page = $this->getPage(self::SLUG_HOME_TERRITORY);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('title', new TextType())
            ->add('before_content', new TextType())
            ->add('content', new TextType())
            ->add('square', new TextType());

        $page->setCustomAttributesScheme($scheme);
        return $page;
    }
	protected function homeVariants()
    {
        $page = $this->getPage(self::SLUG_HOME_VARIANTS);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('title', new TextType())
            ->add('content', new TextType())
            ->add('btn1_title', new TextType())
            ->add('btn1_href', new TextType())
            ->add('btn2_title', new TextType())
            ->add('btn2_href', new TextType());

        $page->setCustomAttributesScheme($scheme);
        return $page;
    }

	protected function homeService()
    {
        $page = $this->getPage(self::SLUG_HOME_SERVICE);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('title', new TextType())
            ->add('content', new TextType());

        $page->setCustomAttributesScheme($scheme);
        return $page;
    }



	protected function infrastructure()
    {
        $page = $this->getPage(self::SLUG_INFRASTRUCTURE);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('title', new TextType())
            ->add('subtitle', new TextType())
            ->add('content', new TextType())
            ->add('stats_title', new TextType())
            ->add('stats', new JsonType());

        $page->setCustomAttributesScheme($scheme);

        return $page;
    }

	protected function map()
    {
        $page = $this->getPage(self::SLUG_MAP);

        $scheme = new CustomAttributesScheme();

        $scheme
            ->add('title', new TextType())
            ->add('content', new TextType());

        $page->setCustomAttributesScheme($scheme);

        return $page;
    }

	protected function finishingsText()
    {
        $page = $this->getPage(self::SLUG_FINISHINGS_TEXT);

        $scheme = new CustomAttributesScheme();

        $scheme
        	->add('title', new TextType())
			->add('content_title', new TextType())
            ->add('content', new TextType());

        $page->setCustomAttributesScheme($scheme);

        return $page;
    }

	protected function finishingsApartmentTypes()
    {
        $page = $this->getPage(self::SLUG_FINISHINGS_APARTMENT_TYPES);

        $scheme = new CustomAttributesScheme();

        $scheme
			->add('title', new TextType())
			->add('content', new TextType());

        $page->setCustomAttributesScheme($scheme);

        return $page;
    }

    protected function harborExcursionText()
{
    $page = $this->getPage(self::SLUG_HARBOR_EXCURSION_TEXT);

    $scheme = new CustomAttributesScheme();

    $scheme
        ->add('title1', new TextType())
        ->add('title2', new TextType())
        ->add('desc', new TextType());

    $page->setCustomAttributesScheme($scheme);

    return $page;
}

    public function loadKeys($slugs)
    {
        $this->dataLoad = Page::query()->with('customAttributeRelation')->whereIn('slug', $slugs)->get();

        return $this;
    }

    public function reset()
    {
        $this->dataLoad = null;
    }

    public function getPage($slug)
    {
        if ($this->dataLoad) {
            $page = $this->dataLoad->where('slug', $slug)->first();

            if ($page) {
                return $page;
            }
        }

        return Page::query()->firstOrCreate(['slug' => $slug]);
    }

    public function getComponents($slug)
    {
        switch ($slug) {
            case self::SLUG_HEAD_MENU:
                return $this->headMenu();
            case self::SLUG_LEFT_MENU:
                return $this->leftMenu();
            case self::SLUG_HOME_ABOUT_COMPLEX:
                return $this->homeAboutComplex();
            case self::SLUG_HOME_ABOUT_DEVELOPER:
                return $this->homeAboutDeveloper();
			case self::SLUG_HOME_FIRST_SCREEN:
                return $this->homeFirstScreen();
			case self::SLUG_HOME_TERRITORY:
                return $this->homeTerritory();
			case self::SLUG_HOME_VARIANTS:
                return $this->homeVariants();
			case self::SLUG_HOME_SERVICE:
                return $this->homeService();
            case self::SLUG_SETTINGS:
                return $this->settings();
            case self::SLUG_ABOUT_DEVELOPER:
                return $this->aboutDeveloper();
            case self::SLUG_ABOUT_COMPLEX_BENEFITS:
                return $this->aboutComplexBenefits();
            case self::SLUG_ABOUT_COMPLEX_QUOTES:
                return $this->aboutComplexQuotes();
            case self::SLUG_ABOUT_COMPLEX_GENPLAN:
                return $this->aboutComplexGenplan();
            case self::SLUG_ABOUT_COMPLEX:
                return $this->aboutComplex();
            case self::SLUG_PURCHASE_TERMS_TEXT:
                return $this->purchaseTermsText();
            case self::SLUG_IMMOVABLES_TEXT:
                return $this->immovablesText();
			case self::SLUG_IMMOVABLES_APARTMENT_TYPES:
                return $this->immovablesApartmentTypes();
            case self::SLUG_CONTACTS_TEXT:
                return $this->contactsText();
            case self::PRIVACY_POLICY_TEXT:
                return $this->privacyPolicyText();
            case self::SLUG_SMART_HOUSE_TEXT:
                return $this->smartHouseText();
			case self::SLUG_DROP_MENU_1:
                return $this->dropMenu1();
			case self::SLUG_DROP_MENU_2:
                return $this->dropMenu2();
			case self::SLUG_NAVIGATION_MENU:
                return $this->navigationMenu();
            case self::SLUG_FOOTER_INFRASTRUCTURE:
                return $this->footerMenuInfrastucture();
            case self::SLUG_FOOTER_DECORATION:
                return $this->footerMenuDecoration();
            case self::SLUG_FOOTER_CLIENTS:
                return $this->footerMenuClients();
			case self::SLUG_RATES:
                return $this->rates();
			case self::SLUG_INFRASTRUCTURE:
                return $this->infrastructure();
            case self::SLUG_MAP:
                return $this->map();
            case self::SLUG_FINISHINGS_TEXT:
                return $this->finishingsText();
			case self::SLUG_FINISHINGS_APARTMENT_TYPES:
                return $this->finishingsApartmentTypes();
            case self::SLUG_HARBOR_EXCURSION_TEXT:
                return $this->harborExcursionText();
            default:
                return null;
        }
    }
}
