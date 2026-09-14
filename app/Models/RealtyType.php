<?php

namespace App\Models;

use App\FieldTypes\JsonType;
use App\FieldTypes\TextType;
use App\FieldTypes\BooleanType;
use App\Models\AbstractModels\SeoTagSable;
use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\CustomAttributes\CustomAttributesScheme;
use App\Models\Image\ImageableTrait;
use App\Models\Files\OneFile;
use App\Models\HousType;

class RealtyType extends SeoTagSable implements CustomAttributableInterface
{
    use CustomAttributableTrait;
    use ImageableTrait;
    use OneFile;

    const SLUG_COTTAGES = 'cottages';
    const SLUG_LINEHOUSES = 'linehouses';
    const SLUG_TAUNHAUSY = 'taunhausy';
    const SLUG_URBANVILLA = 'urban-villa';
    const SLUG_CITYHOUSE = 'cityhouse';
    const SLUG_URBANHOUSES = 'urbanhouses';
    const SLUG_DUPLEX = 'duplex';
    const SLUG_PARKING_LOTS = 'parkings-lots';

    protected $fillable = [
        'id',
        'title',
        'slug',
        'square_value',
		'is_disabled',
		'inherit_terms_to_apartments',
		'hide_in_search',
		'no_apartments',
		'order',
        'scenario_title',
        'scenario_description',
        'installment_plan',
        'credit',
        'is_premium'
    ];

    protected $casts = [
        'is_premium' => 'boolean'
    ];

    public function getHrefAttribute(){
    	if(!$this->slug) return '#';
//    	if($this->id == 16) return route('index.parkings.index');

    	return route('index.realty.type.show', ['slug' => $this->slug]);
    }
    
	public function scopeActive($query){
		$query->where('is_disabled', false);
	}
	
    public function getCustomAttributesScheme()
    {
        return (new CustomAttributesScheme())
            ->add('content', new TextType())
            ->add('hous_types_tour', new JsonType())
            ->add('head_house_type', new TextType())
            ->add('square_value', new TextType())
            ->add('status', new TextType())
            ->add('prev_desc', new TextType())
            ->add('short_content', new TextType())
            ->add('life_title', new TextType())
            ->add('life_content', new TextType())
			->add('life_btn_side_text', new TextType())
//            ->add('tur_3d', new TextType())
//            ->add('title_tur_3d', new TextType())
            ->add('content_title', new TextType())
            ->add('button_title_3d', new TextType())
            ->add('button_href_3d', new TextType())
            ->add('promo', new TextType())
            ->add('genplan_polygon_bg', new TextType())
            ->add('video_title', new TextType())
            ->add('title_singular', new TextType())
            ->add('title_about', new TextType())
//            ->add('title_accusative', new TextType())
            
            ->add('map_notif_title', new TextType())
            ->add('map_notif_content', new TextType())
            ->add('map_notif_btn_title', new TextType())
            ->add('map_notif_btn_link', new TextType())

            ->add('show_list_first', new BooleanType());
    }

    public function housTypes()
    {
        $houseCollect = $this->belongsToMany(HousType::class, 'hous_type_realty_type', 'realty_type_id', 'hous_type_id')->where('is_disabled',0)->orderBy('order', 'ASC');
        return $houseCollect;
    }
	public function housTypesAll()
    {
        return $this->belongsToMany(HousType::class, 'hous_type_realty_type', 'realty_type_id', 'hous_type_id');
    }

    public function constructionProgressImage()
    {
        return $this->image()->where('type', 'construction_progress');
    }

    public function constructionProgressImages()
    {
        return $this->images()->where('type', 'construction_progress');
    }

    public function mainImage()
    {
        return $this->image()->where('type', 'main');
    }

    public function mainImages()
    {
        return $this->images()->where('type', 'main');
    }
    
    public function smallImage()
    {
        return $this->image()->where('type', 'small');
    }

    public function smallImages()
    {
        return $this->images()->where('type', 'small');
    }

    public function lifeImage()
    {
        return $this->image()->where('type', 'life');
    }

    public function lifeImages()
    {
        return $this->images()->where('type', 'life');
    }

    public function sliderImages()
    {
        return $this->images()->where('type', 'slider');
    }

     public function mobileSliderImages()
    {
        return $this->images()->where('type', 'mobile_slider');
    }

    public function imagesConfig()
    {
        return [
            'main' => [
                'index' => [
                    'width' => 1906,
                    'height' => 701,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'preview' => [
                    'width' => 390,
                    'height' => 280,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'menu' => [
                    'width' => 140,
                    'height' => 80,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
//                'card' => [
//                    'width' => 520,
//                    'height' => 760,
//                    'quality' => 90,
//                    'resizing_type' => 'fill',
//                    'gravity' => 'sm',
//                ],
            ],
            'small' => [
            	'card' => [
                    'width' => 520,
                    'height' => 760,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'card_wide' => [
                    'width' => 564,
                    'height' => 640,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
			],
            'life' => [
				'size480_480' => [
                    'width' => 480,
                    'height' => 480,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'size480_360' => [
                    'width' => 480,
                    'height' => 360,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
            ],
            'construction_progress' => [
                'index' => [
                    'width' => 870,
                    'height' => 420,
                    'quality' => 90,
                ],
				'label' => [
					'width' => 24,
					'height' => 24,
					'quality' => 90,
					'resizing_type' => 'fill',
					'gravity' => 'sm',
				],
            ],
            'slider' => [
                'index' => [
                    'width' => 1440,
                    'height' => 584,
                    'quality' => 90,
                    'resizing_type' => 'fill-down',
					'gravity' => 'sm',
                ],
                'preview' => [
                    'width' => 376,
                    'height' => 519,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'genplan-list' => [
                    'width' => 372,
                    'height' => 237,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'big' => [
                    'height' => 900,
                    'quality' => 90,
                ],
            ],
            'mobile_slider' => [
                'index' => [
                    'width' => 1440,
                    'height' => 584,
                    'quality' => 90,
                    'resizing_type' => 'fill-down',
					'gravity' => 'sm',
                ],
                'preview' => [
                    'width' => 376,
                    'height' => 519,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'genplan-list' => [
                    'width' => 372,
                    'height' => 237,
                    'quality' => 90,
                    'resizing_type' => 'fill',
                    'gravity' => 'sm',
                ],
                'big' => [
                    'height' => 900,
                    'quality' => 90,
                ],
            ],
        ];
    }

    public function getDateUseMonth()
    {
        $day = $this->created_at->day;
        $year = $this->created_at->year;

        return "$day "  . __('dates.month.long_past.' . $this->created_at->month) . " $year";
    }
    

	public function getMaxFloor(){
		$maxFloorNumber = (int) $this->housTypes->flatMap(function ($housType) {
			return $housType->floors;
		})->max('floor_number');
		
		return $maxFloorNumber;
	}
	
	public function getApartmentsCt(){
		if(!$this->housTypes) return 0;
		$ct = 0;
		foreach ($this->housTypes as $key => $housType) {
			$ct += $housType->apartmentsCt;
		}
		
		return $ct;
	}
	
	public function purchaseTerms()
	{
		return $this->belongsToMany(PurchaseTerm::class);
	}

    public function lifeScenarios()
    {
        return $this->hasMany(LifeScenario::class);
    }
}
